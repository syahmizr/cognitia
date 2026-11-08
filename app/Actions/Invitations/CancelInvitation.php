<?php

namespace App\Actions\Invitations;

use App\Enums\InvitationStatus;
use App\Models\AuditLog;
use App\Models\ChildInvitation;
use App\Models\User;

class CancelInvitation
{
    /**
     * Revoke a pending invitation so its link can no longer be used.
     */
    public function handle(ChildInvitation $invitation, User $parent): void
    {
        if ($invitation->status !== InvitationStatus::Pending) {
            return;
        }

        $invitation->update([
            'status' => InvitationStatus::Revoked,
            'revoked_at' => now(),
        ]);

        AuditLog::record('invitation.revoked', $invitation, $invitation->child_profile_id, actor: $parent);
    }
}
