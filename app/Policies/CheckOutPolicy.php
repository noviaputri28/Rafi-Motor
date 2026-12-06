<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\CheckOut;
use App\Models\User;

class CheckOutPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isInternal();
    }

    public function view(User $user, CheckOut $checkOut): bool
    {
        return $user->isInternal() || $user->customer?->id === $checkOut->reservation->customer_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Fleet);
    }

    public function post(User $user, CheckOut $checkOut): bool
    {
        return $user->hasRole(UserRole::Fleet);
    }
}
