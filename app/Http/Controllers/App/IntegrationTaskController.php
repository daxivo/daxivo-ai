<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\IntegrationProject;
use App\Models\IntegrationTask;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IntegrationTaskController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', IntegrationTask::class);
        $workspace = $request->user()->activeWorkspace();

        $tasks = IntegrationTask::forWorkspace($workspace)
            ->with(['project', 'assignee'])
            ->orderByRaw("CASE status WHEN 'todo' THEN 1 WHEN 'in_progress' THEN 2 WHEN 'review' THEN 3 ELSE 4 END")
            ->orderBy('due_date')
            ->paginate(20);

        $projects = IntegrationProject::forWorkspace($workspace)->orderBy('name')->get();
        $members = $workspace->users()->orderBy('name')->get();

        return view('app.tasks.index', compact('tasks', 'projects', 'members'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', IntegrationTask::class);
        $workspace = $request->user()->activeWorkspace();

        $data = $request->validate([
            'integration_project_id' => ['required', 'integer', 'exists:integration_projects,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:todo,in_progress,review,done'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'assignee_id' => ['nullable', 'integer', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
        ]);

        $project = IntegrationProject::forWorkspace($workspace)->findOrFail($data['integration_project_id']);

        $task = IntegrationTask::create([
            'workspace_id' => $workspace->id,
            'integration_project_id' => $project->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'status' => $data['status'],
            'priority' => $data['priority'],
            'assignee_id' => $data['assignee_id'] ?? null,
            'due_date' => $data['due_date'] ?? null,
        ]);

        AuditLog::record('task.created', $task, null, ['title' => $task->title]);

        return back()->with('status', 'Task added.');
    }

    public function update(Request $request, IntegrationTask $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $data = $request->validate([
            'status' => ['required', 'in:todo,in_progress,review,done'],
            'priority' => ['nullable', 'in:low,medium,high,critical'],
        ]);

        $task->update(array_filter($data, fn ($v) => $v !== null));
        AuditLog::record('task.updated', $task, null, $data);

        return back()->with('status', 'Task updated.');
    }

    public function destroy(IntegrationTask $task): RedirectResponse
    {
        $this->authorize('delete', $task);
        $task->delete();
        AuditLog::record('task.deleted', $task);

        return back()->with('status', 'Task removed.');
    }
}
