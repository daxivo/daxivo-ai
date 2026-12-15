<?php

namespace App\Policies;

use App\Models\IntegrationTask;
use App\Models\User;

class IntegrationTaskPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function update(User $user, IntegrationTask $task): bool
    {
        return $this->inActiveWorkspace($user, $task) && $user->canEditTechnicalRecords();
    }

    public function delete(User $user, IntegrationTask $task): bool
    {
        return $this->inActiveWorkspace($user, $task) && $user->canEditTechnicalRecords();
    }
}
