<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Reservation;
use App\Models\User;

class ReservationPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isCmsUser($user);
    }

    public function view(User $user, Reservation $reservation): bool
    {
        return $this->isCmsUser($user);
    }

    public function updateStatus(User $user, Reservation $reservation): bool
    {
        return $this->isCmsUser($user);
    }

    public function updateInternalNote(User $user, Reservation $reservation): bool
    {
        return $this->isCmsUser($user);
    }

    private function isCmsUser(User $user): bool
    {
        return in_array($user->role, [UserRole::Owner, UserRole::Staff], true) && $user->is_active;
    }
}
