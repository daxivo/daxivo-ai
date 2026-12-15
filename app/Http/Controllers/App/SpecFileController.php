<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\Api;
use App\Models\ApiVersion;
use App\Models\AuditLog;
use App\Models\SpecFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpecFileController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', SpecFile::class);
        $workspace = $request->user()->activeWorkspace();

        $specFiles = SpecFile::forWorkspace($workspace)
            ->with(['api', 'version', 'uploader'])
            ->latest()
            ->paginate(15);

        $apis = Api::forWorkspace($workspace)->orderBy('name')->get();
        $versions = ApiVersion::forWorkspace($workspace)->with('api')->orderByDesc('id')->get();

        return view('app.specifications.index', compact('specFiles', 'apis', 'versions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', SpecFile::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'api_id' => ['required', 'integer', 'exists:apis,id'],
            'api_version_id' => ['nullable', 'integer', 'exists:api_versions,id'],
            'file' => ['required', 'file', 'max:5120', 'extensions:json,yaml,yml,pdf,md'],
        ]);

        $api = Api::forWorkspace($workspace)->findOrFail($data['api_id']);
        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $format = $ext === 'yml' ? 'yaml' : $ext;

        $path = $file->store("specs/{$workspace->id}", 'local');

        $spec = SpecFile::create([
            'workspace_id' => $workspace->id,
            'api_id' => $api->id,
            'api_version_id' => $data['api_version_id'] ?? null,
            'original_name' => $file->getClientOriginalName(),
            'storage_path' => $path,
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'format' => $format,
            'uploaded_by' => $request->user()->id,
        ]);

        AuditLog::record('spec_file.uploaded', $spec, null, ['name' => $spec->original_name]);

        return back()->with('status', 'Specification file uploaded to private storage.');
    }

    public function download(SpecFile $specFile): StreamedResponse
    {
        $this->authorize('view', $specFile);

        abort_unless(Storage::disk('local')->exists($specFile->storage_path), 404);

        return Storage::disk('local')->download($specFile->storage_path, $specFile->original_name);
    }

    public function destroy(SpecFile $specFile): RedirectResponse
    {
        $this->authorize('delete', $specFile);
        Storage::disk('local')->delete($specFile->storage_path);
        $specFile->delete();
        AuditLog::record('spec_file.deleted', $specFile);

        return back()->with('status', 'Specification file removed.');
    }
}
