<?php

namespace App\Policies;

use App\Models\UsageRecord;
use App\Models\User;

class UsageRecordPolicy extends WorkspaceScopedPolicy
{
    public function create(User $user): bool
    {
        return $user->is_active && $user->canEditTechnicalRecords();
    }

    public function delete(User $user, UsageRecord $record): bool
    {
        return $this->inActiveWorkspace($user, $record) && $user->canManageApis();
    }
}
