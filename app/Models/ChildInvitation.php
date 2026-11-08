<?php

namespace App\Models;

use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use Database\Factories\ChildInvitationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $child_profile_id
 * @property int $invited_by_user_id
 * @property string $email
 * @property ChildMemberRole $role
 * @property string|null $relationship_label
 * @property string $token_hash
 * @property InvitationStatus $status
 * @property Carbon $expires_at
 * @property int|null $accepted_by_user_id
 * @property Carbon|null $accepted_at
 * @property Carbon|null $revoked_at
 * @property Carbon|null $created_at
 * @property-read ChildProfile $child
 * @property-read User $inviter
 */
#[Fillable([
    'child_profile_id',
    'invited_by_user_id',
    'email',
    'role',
    'relationship_label',
    'token_hash',
    'status',
    'expires_at',
    'accepted_by_user_id',
    'accepted_at',
    'revoked_at',
])]
#[Hidden(['token_hash'])]
class ChildInvitation extends Model
{
    /** @use HasFactory<ChildInvitationFactory> */
    use HasFactory;

    /**
     * The number of days an invitation remains valid.
     */
    public const VALID_FOR_DAYS = 7;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => ChildMemberRole::class,
            'status' => InvitationStatus::class,
            'expires_at' => 'datetime',
            'accepted_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /**
     * Hash a plain invitation token for storage and lookup.
     */
    public static function hashToken(string $token): string
    {
        return hash('sha256', $token);
    }

    /**
     * Get the child the invitation grants access to.
     *
     * @return BelongsTo<ChildProfile, $this>
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class, 'child_profile_id');
    }

    /**
     * Get the parent who sent the invitation.
     *
     * @return BelongsTo<User, $this>
     */
    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by_user_id');
    }

    /**
     * Get the user who accepted the invitation.
     *
     * @return BelongsTo<User, $this>
     */
    public function acceptedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_by_user_id');
    }

    /**
     * Get the effective status, treating lapsed pending invitations as expired.
     */
    public function effectiveStatus(): InvitationStatus
    {
        if ($this->status === InvitationStatus::Pending && $this->expires_at->isPast()) {
            return InvitationStatus::Expired;
        }

        return $this->status;
    }

    /**
     * Determine whether the invitation can still be accepted.
     */
    public function isAcceptable(): bool
    {
        return $this->effectiveStatus() === InvitationStatus::Pending;
    }
}
