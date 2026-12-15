<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\ApiVersion;
use App\Models\AuditLog;
use App\Models\Release;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReleaseController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Release::class);
        $workspace = $request->user()->activeWorkspace();

        $releases = Release::forWorkspace($workspace)
            ->with(['api', 'apiVersion', 'requester', 'reviewer'])
            ->latest()
            ->paginate(15);

        $apis = Api::forWorkspace($workspace)->orderBy('name')->get();
        $versions = ApiVersion::forWorkspace($workspace)->with('api')->latest()->get();

        return view('app.releases.index', compact('releases', 'apis', 'versions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Release::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'api_id' => ['required', 'integer', 'exists:apis,id'],
            'api_version_id' => ['required', 'integer', 'exists:api_versions,id'],
            'title' => ['required', 'string', 'max:200'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'checklist_docs' => ['nullable', 'boolean'],
            'checklist_tests' => ['nullable', 'boolean'],
            'checklist_compat' => ['nullable', 'boolean'],
        ]);

        $api = Api::forWorkspace($workspace)->findOrFail($data['api_id']);
        $version = ApiVersion::forWorkspace($workspace)->where('api_id', $api->id)->findOrFail($data['api_version_id']);

        $checklist = [
            ['item' => 'All endpoints documented', 'checked' => $request->boolean('checklist_docs')],
            ['item' => 'Test results recorded', 'checked' => $request->boolean('checklist_tests')],
            ['item' => 'Compatibility notes reviewed', 'checked' => $request->boolean('checklist_compat')],
        ];

        $release = Release::create([
            'workspace_id' => $workspace->id,
            'api_id' => $api->id,
            'api_version_id' => $version->id,
            'title' => $data['title'],
            'readiness_checklist' => $checklist,
            'status' => 'pending_review',
            'notes' => $data['notes'] ?? null,
            'requested_by' => $request->user()->id,
        ]);

        AuditLog::record('release.requested', $release, null, ['title' => $release->title]);

        return back()->with('status', 'Release submitted for review.');
    }

    public function approve(Request $request, Release $release): RedirectResponse
    {
        $this->authorize('approve', $release);

        $data = $request->validate([
            'review_comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $release->update([
            'status' => 'approved',
            'review_comment' => $data['review_comment'] ?? 'Approved.',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'release_date' => now(),
        ]);

        AuditLog::record('release.approved', $release, null, ['title' => $release->title]);

        return back()->with('status', 'Release approved and logged.');
    }

    public function reject(Request $request, Release $release): RedirectResponse
    {
        $this->authorize('approve', $release);

        $data = $request->validate([
            'review_comment' => ['required', 'string', 'max:1000'],
        ]);

        $release->update([
            'status' => 'rejected',
            'review_comment' => $data['review_comment'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        AuditLog::record('release.rejected', $release, null, ['reason' => $data['review_comment']]);

        return back()->with('status', 'Release rejected.');
    }

    public function destroy(Release $release): RedirectResponse
    {
        $this->authorize('delete', $release);
        $release->delete();
        AuditLog::record('release.deleted', $release);

        return back()->with('status', 'Release removed.');
    }
}
