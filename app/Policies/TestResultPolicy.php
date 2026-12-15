<?php

namespace App\Policies;

use App\Models\TestResult;
use App\Models\User;

class TestResultPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function delete(User $user, TestResult $result): bool
    {
        return $this->inActiveWorkspace($user, $result) && $user->canManageApis();
    }
}
