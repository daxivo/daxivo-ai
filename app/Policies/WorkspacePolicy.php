<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Workspace;

class WorkspacePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function create(User $user): bool
    {
        return $user->is_active && $user->isAdmin();
    }

    public function update(User $user, Workspace $workspace): bool
    {
        return $user->is_active && $user->isAdmin() && $user->organization_id === $workspace->organization_id;
    }

    public function delete(User $user, Workspace $workspace): bool
    {
        return $user->is_active && $user->isAdmin() && $user->organization_id === $workspace->organization_id;
    }
}
