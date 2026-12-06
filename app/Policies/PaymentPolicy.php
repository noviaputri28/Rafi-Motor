<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isInternal();
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->isInternal();
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Finance);
    }
}
