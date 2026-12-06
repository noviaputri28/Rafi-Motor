<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $user->isInternal() || $user->customer?->id === $reservation->customer_id;
    }

    public function create(User $user): bool
    {
        return $user->isCustomer() || $user->hasRole(UserRole::Rental);
    }

    public function update(User $user, Reservation $reservation): bool
    {
        if (! $reservation->isDraft()) {
            return false;
        }

        return $user->hasRole(UserRole::Rental) || $user->customer?->id === $reservation->customer_id;
    }

    public function confirm(User $user, Reservation $reservation): bool
    {
        return $user->hasRole(UserRole::Rental);
    }

    public function cancel(User $user, Reservation $reservation): bool
    {
        if (! $reservation->canBeCancelled()) {
            return false;
        }

        if ($user->hasRole(UserRole::Rental)) {
            return true;
        }

        return $reservation->isDraft() && $user->customer?->id === $reservation->customer_id;
    }

    public function delete(User $user, Reservation $reservation): bool
    {
        return $reservation->isDraft() && $user->hasRole(UserRole::Rental);
    }
}
