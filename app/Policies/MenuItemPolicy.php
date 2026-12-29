<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\MenuItem;
use App\Models\User;

class MenuItemPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, [UserRole::Owner, UserRole::Staff], true);
    }

    public function view(User $user, MenuItem $menuItem): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    public function update(User $user, MenuItem $menuItem): bool
    {
        return $user->isOwner();
    }

    public function updateStock(User $user, MenuItem $menuItem): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, MenuItem $menuItem): bool
    {
        return $user->isOwner();
    }

    public function restore(User $user, MenuItem $menuItem): bool
    {
        return $user->isOwner();
    }

    public function forceDelete(User $user, MenuItem $menuItem): bool
    {
        return $user->isOwner();
    }
}
