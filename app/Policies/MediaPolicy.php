<?php

namespace App\Policies;

use App\Domain\Media\Models\Media;
use App\Models\User;

class MediaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('media.view');
    }

    public function upload(User $user): bool
    {
        return $user->hasPermission('media.upload');
    }

    public function clearRights(User $user, Media $media): bool
    {
        return $user->hasPermission('media.clear_rights');
    }

    public function delete(User $user, Media $media): bool
    {
        return $user->hasPermission('media.delete');
    }

    public function viewPrivate(User $user, Media $media): bool
    {
        return $user->hasPermission('media.view');
    }
}
