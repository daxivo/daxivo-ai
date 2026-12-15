<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\AuditLog;
use App\Models\Environment;
use App\Models\UsageRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UsageReportController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', UsageRecord::class);
        $workspace = $request->user()->activeWorkspace();

        $records = UsageRecord::forWorkspace($workspace)
            ->with(['api', 'environment'])
            ->latest('recorded_date')
            ->paginate(20);

        $summaryByApi = UsageRecord::forWorkspace($workspace)
            ->join('apis', 'usage_records.api_id', '=', 'apis.id')
            ->selectRaw('apis.name as api_name, SUM(request_count) as total_requests, SUM(error_count) as total_errors, ROUND(AVG(avg_response_ms)) as mean_ms')
            ->groupBy('apis.id', 'apis.name')
            ->orderByDesc('total_requests')
            ->get();

        $dailyTotals = UsageRecord::forWorkspace($workspace)
            ->selectRaw('recorded_date, SUM(request_count) as requests, SUM(error_count) as errors')
            ->groupBy('recorded_date')
            ->orderBy('recorded_date')
            ->limit(14)
            ->get();

        $apis = Api::forWorkspace($workspace)->orderBy('name')->get();
        $environments = Environment::forWorkspace($workspace)->orderBy('name')->get();

        return view('app.usage.index', compact('records', 'summaryByApi', 'dailyTotals', 'apis', 'environments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', UsageRecord::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'api_id' => ['required', 'integer', 'exists:apis,id'],
            'environment_id' => ['nullable', 'integer', 'exists:environments,id'],
            'recorded_date' => ['required', 'date'],
            'request_count' => ['required', 'integer', 'min:0'],
            'error_count' => ['required', 'integer', 'min:0'],
            'avg_response_ms' => ['required', 'integer', 'min:0'],
            'p95_response_ms' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $api = Api::forWorkspace($workspace)->findOrFail($data['api_id']);

        UsageRecord::create([
            'workspace_id' => $workspace->id,
            'api_id' => $api->id,
            'environment_id' => $data['environment_id'] ?? null,
            'recorded_date' => $data['recorded_date'],
            'request_count' => $data['request_count'],
            'error_count' => $data['error_count'],
            'avg_response_ms' => $data['avg_response_ms'],
            'p95_response_ms' => $data['p95_response_ms'] ?? null,
            'source' => 'manual',
            'notes' => $data['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]);

        AuditLog::record('usage.recorded', $api, null, ['date' => $data['recorded_date'], 'requests' => $data['request_count']]);

        return back()->with('status', 'Usage record saved.');
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $this->authorize('create', UsageRecord::class);
        $workspace = $request->user()->activeWorkspace();

        $request->validate([
            'csv_file' => ['required', 'file', 'max:2048', 'extensions:csv,txt'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);

            return back()->withErrors(['csv_file' => 'CSV file is empty.']);
        }

        $header = array_map(fn ($h) => strtolower(trim((string) $h)), $header);
        $imported = 0;
        $rowNum = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $rowNum++;
            if (count($row) !== count($header)) {
                continue;
            }
            $assoc = array_combine($header, $row);
            $validator = Validator::make($assoc, [
                'api_slug' => ['required', 'string'],
                'recorded_date' => ['required', 'date'],
                'request_count' => ['required', 'integer', 'min:0'],
                'error_count' => ['required', 'integer', 'min:0'],
                'avg_response_ms' => ['required', 'integer', 'min:0'],
            ]);

            if ($validator->fails()) {
                continue;
            }

            $api = Api::forWorkspace($workspace)->where('slug', trim($assoc['api_slug']))->first();
            if (! $api) {
                continue;
            }

            UsageRecord::create([
                'workspace_id' => $workspace->id,
                'api_id' => $api->id,
                'recorded_date' => $assoc['recorded_date'],
                'request_count' => (int) $assoc['request_count'],
                'error_count' => (int) $assoc['error_count'],
                'avg_response_ms' => (int) $assoc['avg_response_ms'],
                'p95_response_ms' => isset($assoc['p95_response_ms']) && is_numeric($assoc['p95_response_ms']) ? (int) $assoc['p95_response_ms'] : null,
                'source' => 'csv_import',
                'created_by' => $request->user()->id,
            ]);
            $imported++;
        }
        fclose($handle);

        AuditLog::record('usage.csv_imported', $workspace, null, ['rows' => $imported]);

        return back()->with('status', "Imported {$imported} usage rows from CSV.");
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', UsageRecord::class);
        $workspace = $request->user()->activeWorkspace();

        $rows = UsageRecord::forWorkspace($workspace)
            ->with(['api', 'environment'])
            ->orderByDesc('recorded_date')
            ->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['api_slug', 'api_name', 'environment', 'recorded_date', 'request_count', 'error_count', 'avg_response_ms', 'p95_response_ms', 'source']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->api?->slug,
                    $row->api?->name,
                    $row->environment?->name ?? 'All',
                    $row->recorded_date->toDateString(),
                    $row->request_count,
                    $row->error_count,
                    $row->avg_response_ms,
                    $row->p95_response_ms,
                    $row->source,
                ]);
            }
            fclose($out);
        }, 'daxivo-usage-report-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }
}
