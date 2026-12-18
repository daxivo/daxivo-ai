<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\ApiVersion;
use App\Models\AuditLog;
use App\Models\Endpoint;
use App\Models\IntegrationProject;
use App\Models\IntegrationTask;
use App\Models\Issue;
use App\Models\Release;
use App\Models\TestResult;
use App\Models\UsageRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $workspace = $user->activeWorkspace();

        $apiQuery = Api::forWorkspace($workspace);
        $totalApis = (clone $apiQuery)->count();
        $statusSplit = (clone $apiQuery)
            ->selectRaw('lifecycle_status, COUNT(*) as total')
            ->groupBy('lifecycle_status')
            ->pluck('total', 'lifecycle_status');

        $versionSpread = ApiVersion::forWorkspace($workspace)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $endpointCount = Endpoint::forWorkspace($workspace)->count();
        $openTasks = IntegrationTask::forWorkspace($workspace)
            ->with(['project', 'assignee'])
            ->whereIn('status', ['todo', 'in_progress', 'review'])
            ->orderBy('due_date')
            ->limit(6)
            ->get();

        $pendingReleases = Release::forWorkspace($workspace)
            ->with(['api', 'apiVersion'])
            ->where('status', 'pending_review')
            ->latest()
            ->limit(5)
            ->get();

        $openIssuesCount = Issue::forWorkspace($workspace)->whereIn('status', ['open', 'in_progress'])->count();
        $activeIntegrationsCount = IntegrationProject::forWorkspace($workspace)->whereIn('status', ['planning', 'active'])->count();

        // Usage & Latency Analytics
        $usageAggregate = UsageRecord::forWorkspace($workspace)
            ->selectRaw('COALESCE(SUM(request_count), 0) as total_requests, COALESCE(SUM(error_count), 0) as total_errors, COALESCE(ROUND(AVG(avg_response_ms)), 0) as mean_ms')
            ->first();

        $totalRequests = (int) ($usageAggregate->total_requests ?? 0);
        $totalErrors = (int) ($usageAggregate->total_errors ?? 0);
        $meanLatencyMs = (int) ($usageAggregate->mean_ms ?? 0);
        $errorRate = $totalRequests > 0 ? round(($totalErrors / $totalRequests) * 100, 2) : 0.0;

        $usageTrend = UsageRecord::forWorkspace($workspace)
            ->selectRaw('recorded_date, SUM(request_count) as requests, SUM(error_count) as errors')
            ->groupBy('recorded_date')
            ->orderBy('recorded_date')
            ->limit(14)
            ->get();

        $testStats = TestResult::forWorkspace($workspace)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentActivity = AuditLog::where('workspace_id', $workspace->id)
            ->with('user')
            ->latest('created_at')
            ->limit(8)
            ->get();

        $search = trim((string) $request->query('q', ''));
        $searchResults = null;
        if ($search !== '') {
            $searchResults = [
                'apis' => Api::forWorkspace($workspace)->where('name', 'like', "%{$search}%")->limit(5)->get(),
                'endpoints' => Endpoint::forWorkspace($workspace)->with('api')
                    ->where(fn ($q) => $q->where('path', 'like', "%{$search}%")->orWhere('summary', 'like', "%{$search}%"))
                    ->limit(5)->get(),
                'integrations' => IntegrationProject::forWorkspace($workspace)->where('name', 'like', "%{$search}%")->limit(5)->get(),
            ];
        }

        return view('app.dashboard', compact(
            'workspace',
            'totalApis',
            'statusSplit',
            'versionSpread',
            'endpointCount',
            'openTasks',
            'pendingReleases',
            'openIssuesCount',
            'activeIntegrationsCount',
            'totalRequests',
            'totalErrors',
            'meanLatencyMs',
            'errorRate',
            'usageTrend',
            'testStats',
            'recentActivity',
            'search',
            'searchResults'
        ));
    }

    public function switchWorkspace(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'workspace_id' => ['required', 'integer', 'exists:workspaces,id'],
        ]);

        $user = $request->user();
        $workspace = $user->workspaces()->where('workspaces.id', $data['workspace_id'])->firstOrFail();

        $user->update(['current_workspace_id' => $workspace->id]);
        AuditLog::record('workspace.switched', $workspace, null, ['workspace' => $workspace->name], $workspace->id);

        return back()->with('status', "Switched workspace to {$workspace->name}.");
    }
}
