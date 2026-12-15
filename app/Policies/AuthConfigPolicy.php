<?php

namespace App\Policies;

use App\Models\AuthConfig;
use App\Models\User;

class AuthConfigPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canManageApis();
    }

    public function update(User $user, AuthConfig $authConfig): bool
    {
        return $this->inActiveWorkspace($user, $authConfig) && $user->canManageApis();
    }

    public function delete(User $user, AuthConfig $authConfig): bool
    {
        return $this->inActiveWorkspace($user, $authConfig) && $user->canManageApis();
    }
}
