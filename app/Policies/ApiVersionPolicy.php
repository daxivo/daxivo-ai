<?php

namespace App\Policies;

use App\Models\ApiVersion;
use App\Models\User;

class ApiVersionPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function update(User $user, ApiVersion $version): bool
    {
        return $this->inActiveWorkspace($user, $version) && $user->canEditTechnicalRecords();
    }

    public function delete(User $user, ApiVersion $version): bool
    {
        return $this->inActiveWorkspace($user, $version) && $user->canManageApis();
    }
}
