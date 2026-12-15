<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', AuditLog::class);
        $workspace = $request->user()->activeWorkspace();

        $query = AuditLog::where('workspace_id', $workspace->id)->with('user');

        if ($action = trim((string) $request->query('action', ''))) {
            $query->where('action', 'like', "%{$action}%");
        }

        $logs = $query->latest('created_at')->paginate(30)->withQueryString();

        return view('app.audit-logs.index', compact('logs'));
    }
}
