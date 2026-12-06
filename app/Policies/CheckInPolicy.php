<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\CheckIn;
use App\Models\User;

class CheckInPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isInternal();
    }

    public function view(User $user, CheckIn $checkIn): bool
    {
        return $user->isInternal() || $user->customer?->id === $checkIn->checkOut->reservation->customer_id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Fleet);
    }

    public function post(User $user, CheckIn $checkIn): bool
    {
        return $user->hasRole(UserRole::Fleet);
    }
}
