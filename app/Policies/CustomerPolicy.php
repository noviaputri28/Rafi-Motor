<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isInternal();
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->isInternal() || $user->customer?->id === $customer->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Rental);
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->hasRole(UserRole::Rental);
    }

    public function delete(User $user, Customer $customer): bool
    {
        return false;
    }
}
