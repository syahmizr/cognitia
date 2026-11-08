<?php

namespace App\Policies;

use App\Models\ChildProfile;
use App\Models\User;

class ChildProfilePolicy
{
    /**
     * Any active member may see the minimal child summary (name and age).
     */
    public function view(User $user, ChildProfile $child): bool
    {
        return $user->isMemberOf($child);
    }

    /**
     * Only the primary parent may see the complete profile.
     */
    public function viewFull(User $user, ChildProfile $child): bool
    {
        return $user->isParentOf($child);
    }

    /**
     * Only the primary parent may edit the child's personal information.
     */
    public function update(User $user, ChildProfile $child): bool
    {
        return $user->isParentOf($child);
    }

    /**
     * Only the primary parent may delete the child profile.
     */
    public function delete(User $user, ChildProfile $child): bool
    {
        return $user->isParentOf($child);
    }

    /**
     * Only the primary parent may invite, approve or revoke observers.
     */
    public function manageMembers(User $user, ChildProfile $child): bool
    {
        return $user->isParentOf($child);
    }

    /**
     * Only the primary parent completes the official M-CHAT-R (a parent-report instrument).
     */
    public function screen(User $user, ChildProfile $child): bool
    {
        return $user->isParentOf($child);
    }
}
