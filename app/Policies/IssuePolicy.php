<?php

namespace App\Policies;

use App\Models\Issue;
use App\Models\User;

class IssuePolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && ($user->canEditTechnicalRecords() || $user->hasRole('reviewer'));
    }

    public function update(User $user, Issue $issue): bool
    {
        return $this->inActiveWorkspace($user, $issue) && ($user->canEditTechnicalRecords() || $user->hasRole('reviewer'));
    }

    public function delete(User $user, Issue $issue): bool
    {
        return $this->inActiveWorkspace($user, $issue) && $user->canManageApis();
    }
}
