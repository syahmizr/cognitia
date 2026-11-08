<?php

namespace App\Actions\Invitations;

use App\Enums\ConsentType;
use App\Enums\InvitationStatus;
use App\Enums\MembershipStatus;
use App\Models\AuditLog;
use App\Models\ChildInvitation;
use App\Models\ChildMember;
use App\Models\ConsentRecord;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AcceptInvitation
{
    /**
     * Link the user to the invited child after verifying every acceptance condition.
     *
     * @throws ValidationException
     */
    public function handle(User $user, ChildInvitation $invitation): ChildMember
    {
        try {
            return DB::transaction(function () use ($user, $invitation): ChildMember {
                /** @var ChildInvitation $invitation */
                $invitation = ChildInvitation::query()->lockForUpdate()->findOrFail($invitation->id);

                $this->ensureAcceptable($user, $invitation);

                $membership = ChildMember::create([
                    'child_profile_id' => $invitation->child_profile_id,
                    'user_id' => $user->id,
                    'role' => $invitation->role,
                    'relationship_label' => $invitation->relationship_label,
                    'status' => MembershipStatus::Active,
                    'child_invitation_id' => $invitation->id,
                    'joined_at' => now(),
                ]);

                $invitation->update([
                    'status' => InvitationStatus::Accepted,
                    'accepted_by_user_id' => $user->id,
                    'accepted_at' => now(),
                ]);

                ConsentRecord::record($user, ConsentType::ObserverPrivacyAcknowledgement, $invitation->child);

                AuditLog::record('invitation.accepted', $invitation, $invitation->child_profile_id, ['role' => $invitation->role->value], $user);

                return $membership;
            });
        } catch (UniqueConstraintViolationException) {
            $exception = ValidationException::withMessages([
                'invitation' => __('Your account is already linked to a child. Each account can be linked to only one child.'),
            ]);
        } catch (ValidationException $exception) {
            //
        }

        AuditLog::record('invitation.rejected', $invitation, $invitation->child_profile_id, ['reason' => $exception->getMessage()], $user);

        throw $exception;
    }

    /**
     * Ensure the invitation may be accepted by the user.
     *
     * @throws ValidationException
     */
    private function ensureAcceptable(User $user, ChildInvitation $invitation): void
    {
        $failure = match (true) {
            ! $invitation->isAcceptable() => __('This invitation is no longer valid. Please ask the parent to send a new invitation.'),
            $user->isAdmin() => __('Administrator accounts cannot be linked to a child.'),
            ! $user->hasVerifiedEmail() => __('Please verify your email address before accepting an invitation.'),
            Str::lower($user->email) !== $invitation->email => __('This invitation was sent to a different email address. Please log in with the invited email address.'),
            ! $user->canJoinChild() => __('Your account is already linked to a child. Each account can be linked to only one child.'),
            default => null,
        };

        if ($failure !== null) {
            throw ValidationException::withMessages(['invitation' => $failure]);
        }
    }
}
