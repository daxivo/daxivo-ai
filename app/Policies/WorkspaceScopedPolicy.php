<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class WorkspaceScopedPolicy
{
    protected function inActiveWorkspace(User $user, Model $model): bool
    {
        $workspace = $user->activeWorkspace();

        return $workspace !== null && (int) $model->getAttribute('workspace_id') === (int) $workspace->id;
    }

    public function viewAny(User $user): bool
    {
        return $user->is_active && $user->activeWorkspace() !== null;
    }

    public function view(User $user, Model $model): bool
    {
        return $user->is_active && $this->inActiveWorkspace($user, $model);
    }
}
