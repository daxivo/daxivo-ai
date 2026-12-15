<?php

namespace App\Policies;

use App\Models\IntegrationProject;
use App\Models\User;

class IntegrationProjectPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function update(User $user, IntegrationProject $project): bool
    {
        return $this->inActiveWorkspace($user, $project) && $user->canEditTechnicalRecords();
    }

    public function delete(User $user, IntegrationProject $project): bool
    {
        return $this->inActiveWorkspace($user, $project) && $user->canManageApis();
    }
}
