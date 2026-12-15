<?php

namespace App\Policies;

use App\Models\TestCase;
use App\Models\User;

class TestCasePolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function update(User $user, TestCase $testCase): bool
    {
        return $this->inActiveWorkspace($user, $testCase) && $user->canEditTechnicalRecords();
    }

    public function delete(User $user, TestCase $testCase): bool
    {
        return $this->inActiveWorkspace($user, $testCase) && $user->canEditTechnicalRecords();
    }
}
