<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isStaff($user);
    }

    public function view(User $user, Order $order): bool
    {
        return $this->isStaff($user);
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $this->isStaff($user);
    }

    private function isStaff(User $user): bool
    {
        return $user->isActive()
            && in_array($user->role, [UserRole::Admin, UserRole::Cashier], true);
    }
}
