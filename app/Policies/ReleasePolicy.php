<?php

namespace App\Policies;

use App\Models\Release;
use App\Models\User;

class ReleasePolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function approve(User $user, Release $release): bool
    {
        return $this->inActiveWorkspace($user, $release) && $user->canApproveReleases();
    }

    public function delete(User $user, Release $release): bool
    {
        return $this->inActiveWorkspace($user, $release) && $user->canManageApis();
    }
}
