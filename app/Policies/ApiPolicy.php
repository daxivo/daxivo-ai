<?php

namespace App\Policies;

use App\Models\Api;
use App\Models\User;

class ApiPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canManageApis();
    }

    public function update(User $user, Api $api): bool
    {
        return $this->inActiveWorkspace($user, $api) && $user->canManageApis();
    }

    public function delete(User $user, Api $api): bool
    {
        return $this->inActiveWorkspace($user, $api) && $user->canManageApis();
    }
}
