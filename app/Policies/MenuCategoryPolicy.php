<?php

namespace App\Policies;

use App\Models\MenuCategory;
use App\Models\User;

class MenuCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner();
    }

    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    public function update(User $user, MenuCategory $menuCategory): bool
    {
        return $user->isOwner();
    }

    public function delete(User $user, MenuCategory $menuCategory): bool
    {
        return $user->isOwner();
    }
}
