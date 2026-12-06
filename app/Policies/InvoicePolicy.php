<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->isInternal() || $user->customer?->id === $invoice->customer_id;
    }

    public function post(User $user, Invoice $invoice): bool
    {
        return $user->hasRole(UserRole::Finance);
    }

    public function cancel(User $user, Invoice $invoice): bool
    {
        return $user->hasRole(UserRole::Finance);
    }

    public function pay(User $user, Invoice $invoice): bool
    {
        return $user->hasRole(UserRole::Finance);
    }
}
