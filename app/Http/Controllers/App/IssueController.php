<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\AuditLog;
use App\Models\Issue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IssueController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Issue::class);
        $workspace = $request->user()->activeWorkspace();

        $issues = Issue::forWorkspace($workspace)
            ->with(['api', 'reporter', 'assignee'])
            ->latest()
            ->paginate(15);

        $apis = Api::forWorkspace($workspace)->orderBy('name')->get();

        return view('app.issues.index', compact('issues', 'apis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Issue::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'api_id' => ['nullable', 'integer', 'exists:apis,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'severity' => ['required', 'in:low,medium,high,critical'],
        ]);

        $apiId = null;
        if (! empty($data['api_id'])) {
            $apiId = Api::forWorkspace($workspace)->findOrFail($data['api_id'])->id;
        }

        $issue = Issue::create([
            'workspace_id' => $workspace->id,
            'api_id' => $apiId,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'severity' => $data['severity'],
            'status' => 'open',
            'reported_by' => $request->user()->id,
        ]);

        AuditLog::record('issue.created', $issue, null, ['title' => $issue->title]);

        return back()->with('status', 'Issue logged.');
    }

    public function update(Request $request, Issue $issue): RedirectResponse
    {
        $this->authorize('update', $issue);

        $data = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
        ]);

        $issue->update($data);
        AuditLog::record('issue.updated', $issue, null, $data);

        return back()->with('status', 'Issue status updated.');
    }

    public function destroy(Issue $issue): RedirectResponse
    {
        $this->authorize('delete', $issue);
        $issue->delete();
        AuditLog::record('issue.deleted', $issue);

        return back()->with('status', 'Issue removed.');
    }
}
