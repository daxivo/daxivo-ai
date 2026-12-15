<?php

namespace App\Policies;

use App\Models\User;

class LeadPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active && $user->isAdmin();
    }

    public function update(User $user): bool
    {
        return $user->is_active && $user->isAdmin();
    }
}
