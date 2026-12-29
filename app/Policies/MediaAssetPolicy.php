<?php

namespace App\Policies;

use App\Models\MediaAsset;
use App\Models\User;

class MediaAssetPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isOwner();
    }

    public function create(User $user): bool
    {
        return $user->isOwner();
    }

    public function update(User $user, MediaAsset $mediaAsset): bool
    {
        return $user->isOwner();
    }

    public function delete(User $user, MediaAsset $mediaAsset): bool
    {
        return $user->isOwner();
    }
}
