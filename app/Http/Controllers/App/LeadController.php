<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Lead;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Lead::class);

        $query = Lead::query();
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $leads = $query->latest()->paginate(20)->withQueryString();

        return view('app.leads.index', compact('leads'));
    }

    public function updateStatus(Request $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,qualified,archived'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $lead->update($data);
        AuditLog::record('lead.updated', $lead, null, ['status' => $lead->status]);

        return back()->with('status', 'Lead updated.');
    }
}
