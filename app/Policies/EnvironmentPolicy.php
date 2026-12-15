<?php

namespace App\Policies;

use App\Models\Environment;
use App\Models\User;

class EnvironmentPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canManageApis();
    }

    public function update(User $user, Environment $environment): bool
    {
        return $this->inActiveWorkspace($user, $environment) && $user->canManageApis();
    }

    public function delete(User $user, Environment $environment): bool
    {
        return $this->inActiveWorkspace($user, $environment) && $user->isAdmin();
    }
}
