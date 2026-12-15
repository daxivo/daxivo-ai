<?php

namespace App\Policies;

use App\Models\SpecFile;
use App\Models\User;

class SpecFilePolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function delete(User $user, SpecFile $specFile): bool
    {
        return $this->inActiveWorkspace($user, $specFile) && $user->canEditTechnicalRecords();
    }
}
