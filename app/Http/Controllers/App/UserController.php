<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', User::class);

        $users = User::where('organization_id', $request->user()->organization_id)
            ->with(['role', 'workspaces'])
            ->orderBy('name')
            ->paginate(20);

        $roles = Role::orderBy('id')->get();
        $workspaces = $request->user()->organization->workspaces()->orderBy('name')->get();

        return view('app.users.index', compact('users', 'roles', 'workspaces'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', User::class);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'workspace_id' => ['required', 'integer', 'exists:workspaces,id'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $plainPassword = $data['password'] ?: Str::password(16);

        $user = User::create([
            'organization_id' => $request->user()->organization_id,
            'role_id' => $data['role_id'],
            'current_workspace_id' => $data['workspace_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($plainPassword),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
        $user->workspaces()->sync([$data['workspace_id']]);

        AuditLog::record('user.invited', $user, null, ['email' => $user->email]);

        return back()->with('status', "User {$user->email} created.");
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        $data = $request->validate([
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $oldRole = $user->role?->name;
        $user->update(['role_id' => $data['role_id']]);
        AuditLog::record('user.role_updated', $user, ['role' => $oldRole], ['role_id' => $data['role_id']]);

        return back()->with('status', 'User role updated.');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        $this->authorize('update', $user);

        if ($request->user()->id === $user->id) {
            return back()->withErrors(['user' => 'You cannot deactivate your own account.']);
        }

        $user->update(['is_active' => ! $user->is_active]);
        AuditLog::record('user.status_toggled', $user, null, ['is_active' => $user->is_active]);

        return back()->with('status', $user->is_active ? 'User activated.' : 'User deactivated.');
    }
}
