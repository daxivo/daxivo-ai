<?php

namespace App\Policies;

use App\Models\Endpoint;
use App\Models\User;

class EndpointPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function update(User $user, Endpoint $endpoint): bool
    {
        return $this->inActiveWorkspace($user, $endpoint) && $user->canEditTechnicalRecords();
    }

    public function delete(User $user, Endpoint $endpoint): bool
    {
        return $this->inActiveWorkspace($user, $endpoint) && $user->canEditTechnicalRecords();
    }
}
