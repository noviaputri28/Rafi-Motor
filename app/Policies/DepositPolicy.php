<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Deposit;
use App\Models\User;

class DepositPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isInternal();
    }

    public function view(User $user, Deposit $deposit): bool
    {
        return $user->isInternal();
    }

    public function settle(User $user, Deposit $deposit): bool
    {
        return $user->hasRole(UserRole::Finance);
    }
}
