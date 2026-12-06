<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Maintenance;
use App\Models\User;

class MaintenancePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isInternal();
    }

    public function view(User $user, Maintenance $maintenance): bool
    {
        return $user->isInternal();
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Maintenance);
    }

    public function update(User $user, Maintenance $maintenance): bool
    {
        return $user->hasRole(UserRole::Maintenance);
    }
}
