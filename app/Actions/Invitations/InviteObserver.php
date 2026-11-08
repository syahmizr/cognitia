<?php

namespace App\Actions\Invitations;

use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use App\Models\AuditLog;
use App\Models\ChildInvitation;
use App\Models\ChildProfile;
use App\Models\User;
use App\Notifications\ObserverInvitationNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InviteObserver
{
    /**
     * Invite an external observer to the parent's child and email them a secure link.
     *
     * The plain token exists only in the emailed link; only its SHA-256 hash is stored.
     *
     * @throws ValidationException
     */
    public function handle(User $parent, ChildProfile $child, string $email, ChildMemberRole $role, ?string $relationshipLabel): ChildInvitation
    {
        $email = Str::lower(trim($email));

        if ($email === Str::lower($parent->email)) {
            throw ValidationException::withMessages(['email' => __('You cannot invite yourself.')]);
        }

        $alreadyMember = $child->activeMembers()
            ->whereHas('user', fn ($query) => $query->where('email', $email))
            ->exists();

        if ($alreadyMember) {
            throw ValidationException::withMessages(['email' => __('This person already has access to :name.', ['name' => $child->display_name])]);
        }

        $token = Str::random(64);

        $invitation = DB::transaction(function () use ($parent, $child, $email, $role, $relationshipLabel, $token): ChildInvitation {
            $this->expireLapsedInvitation($child, $email);

            $pendingExists = $child->invitations()
                ->where('email', $email)
                ->where('status', InvitationStatus::Pending)
                ->lockForUpdate()
                ->exists();

            if ($pendingExists) {
                throw ValidationException::withMessages(['email' => __('An invitation is already pending for this email address.')]);
            }

            $invitation = $child->invitations()->create([
                'invited_by_user_id' => $parent->id,
                'email' => $email,
                'role' => $role,
                'relationship_label' => $relationshipLabel,
                'token_hash' => ChildInvitation::hashToken($token),
                'status' => InvitationStatus::Pending,
                'expires_at' => now()->addDays(ChildInvitation::VALID_FOR_DAYS),
            ]);

            AuditLog::record('invitation.created', $invitation, $child->id, ['role' => $role->value], $parent);

            return $invitation;
        });

        Notification::route('mail', $email)->notify(
            new ObserverInvitationNotification($invitation, $token, $parent->name, $child->display_name),
        );

        return $invitation;
    }

    /**
     * Mark a lapsed pending invitation for the same email as expired so a new one can be sent.
     */
    private function expireLapsedInvitation(ChildProfile $child, string $email): void
    {
        $child->invitations()
            ->where('email', $email)
            ->where('status', InvitationStatus::Pending)
            ->where('expires_at', '<', now())
            ->update(['status' => InvitationStatus::Expired]);
    }
}
