<?php

namespace App\Actions\Members;

use App\Enums\MembershipStatus;
use App\Models\AuditLog;
use App\Models\ChildMember;
use App\Models\User;
use InvalidArgumentException;

class RevokeMembership
{
    /**
     * End an observer's access to the child. Their submitted observations are kept.
     *
     * Used both by the parent (revoke) and by the observer (leave).
     */
    public function handle(ChildMember $membership, User $actor): void
    {
        if ($membership->isParent()) {
            throw new InvalidArgumentException('The primary parent membership cannot be revoked.');
        }

        if (! $membership->isActive()) {
            return;
        }

        $membership->update([
            'status' => MembershipStatus::Revoked,
            'revoked_at' => now(),
            'revoked_by_user_id' => $actor->id,
        ]);

        $action = $actor->id === $membership->user_id ? 'membership.left' : 'membership.revoked';

        AuditLog::record($action, $membership, $membership->child_profile_id, ['role' => $membership->role->value], $actor);
    }
}
