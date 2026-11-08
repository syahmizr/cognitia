<?php

namespace App\Models;

use App\Enums\ChildMemberRole;
use App\Enums\MembershipStatus;
use Database\Factories\ChildMemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $child_profile_id
 * @property int $user_id
 * @property ChildMemberRole $role
 * @property string|null $relationship_label
 * @property MembershipStatus $status
 * @property int|null $child_invitation_id
 * @property Carbon $joined_at
 * @property Carbon|null $revoked_at
 * @property int|null $revoked_by_user_id
 * @property-read ChildProfile $child
 * @property-read User $user
 */
#[Fillable([
    'child_profile_id',
    'user_id',
    'role',
    'relationship_label',
    'status',
    'child_invitation_id',
    'joined_at',
    'revoked_at',
    'revoked_by_user_id',
])]
class ChildMember extends Model
{
    /** @use HasFactory<ChildMemberFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => ChildMemberRole::class,
            'status' => MembershipStatus::class,
            'joined_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    /**
     * Get the child the membership belongs to.
     *
     * @return BelongsTo<ChildProfile, $this>
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class, 'child_profile_id');
    }

    /**
     * Get the user holding the membership.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the invitation through which the membership was created.
     *
     * @return BelongsTo<ChildInvitation, $this>
     */
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(ChildInvitation::class, 'child_invitation_id');
    }

    /**
     * Scope the query to active memberships.
     *
     * @param  Builder<ChildMember>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('status', MembershipStatus::Active);
    }

    /**
     * Determine whether this membership is the child's primary parent.
     */
    public function isParent(): bool
    {
        return $this->role === ChildMemberRole::Parent;
    }

    /**
     * Determine whether this membership is currently active.
     */
    public function isActive(): bool
    {
        return $this->status === MembershipStatus::Active;
    }
}
