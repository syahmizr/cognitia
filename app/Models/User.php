<?php

namespace App\Models;

use App\Enums\ChildMemberRole;
use App\Enums\MembershipStatus;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $locale
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property bool $is_admin
 * @property Carbon|null $suspended_at
 * @property string|null $remember_token
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read ChildMember|null $activeMembership
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The session key holding the child chosen with the child switcher.
     */
    public const CURRENT_CHILD_SESSION_KEY = 'current_child_id';

    /**
     * The session key set once the user has explicitly chosen a child in this session.
     */
    public const CHILD_CHOSEN_SESSION_KEY = 'current_child_chosen';

    /**
     * The model's default attribute values.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_admin' => false,
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'suspended_at' => 'datetime',
        ];
    }

    /**
     * Determine whether an administrator has suspended the account.
     */
    public function isSuspended(): bool
    {
        return $this->suspended_at !== null;
    }

    /**
     * Get a human readable description of the account's role.
     */
    public function roleLabel(): string
    {
        if ($this->isAdmin()) {
            return __('Administrator');
        }

        $roles = $this->activeMemberships()->get()->map(fn (ChildMember $membership): string => $membership->role->label())->unique();

        return match ($roles->count()) {
            0 => __('Not linked'),
            1 => $this->activeMemberships()->count() > 1
                ? __(':role of :count children', ['role' => $roles->first(), 'count' => $this->activeMemberships()->count()])
                : (string) $roles->first(),
            default => $roles->implode(', '),
        };
    }

    /**
     * Get every child membership (current and revoked) held by the user.
     *
     * @return HasMany<ChildMember, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(ChildMember::class);
    }

    /**
     * Get the directory places the user saved.
     *
     * @return BelongsToMany<SupportProvider, $this>
     */
    public function savedSupportProviders(): BelongsToMany
    {
        return $this->belongsToMany(SupportProvider::class, 'saved_support_providers')->withTimestamps();
    }

    /**
     * Get the Learning Hub items the user saved, viewed or finished.
     *
     * @return HasMany<LearningActivity, $this>
     */
    public function learningActivities(): HasMany
    {
        return $this->hasMany(LearningActivity::class);
    }

    /**
     * Get the user's active memberships, one per linked child.
     *
     * @return HasMany<ChildMember, $this>
     */
    public function activeMemberships(): HasMany
    {
        return $this->hasMany(ChildMember::class)->where('status', MembershipStatus::Active);
    }

    /**
     * The membership of the child the user is working with now: the one chosen in this session,
     * otherwise the first child they are the parent of, otherwise their first observer link.
     *
     * A chosen child is only honoured while the membership is still active, so revoking access
     * takes effect on the next request.
     *
     * @return Attribute<ChildMember|null, never>
     */
    protected function activeMembership(): Attribute
    {
        return Attribute::get(fn (): ?ChildMember => $this->currentMembership())->shouldCache();
    }

    /**
     * Work out the current membership (see activeMembership).
     */
    public function currentMembership(): ?ChildMember
    {
        if ($this->getKey() === null || $this->isAdmin()) {
            return null;
        }

        $memberships = ChildMember::query()
            ->where('user_id', $this->getKey())
            ->where('status', MembershipStatus::Active)
            ->orderByRaw("case when role = 'parent' then 0 else 1 end")
            ->orderBy('id')
            ->get();

        $chosen = Auth::id() === $this->getKey() ? (int) session(self::CURRENT_CHILD_SESSION_KEY) : 0;

        return $memberships->firstWhere('child_profile_id', $chosen) ?? $memberships->first();
    }

    /**
     * Forget the cached current membership, after switching child or joining a new one.
     */
    public function forgetCurrentMembership(): void
    {
        unset($this->attributeCastCache['activeMembership']);
    }

    /**
     * The user's active membership of the given child, if any.
     */
    public function membershipFor(ChildProfile $child): ?ChildMember
    {
        return ChildMember::query()
            ->where('user_id', $this->getKey())
            ->where('child_profile_id', $child->getKey())
            ->where('status', MembershipStatus::Active)
            ->first();
    }

    /**
     * Get the child the user is currently working with.
     */
    public function child(): ?ChildProfile
    {
        return $this->activeMembership?->child;
    }

    /**
     * Determine whether the user is a system administrator.
     */
    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    /**
     * Determine whether the user is the primary parent of their linked child.
     */
    public function isParent(): bool
    {
        return $this->activeMembership?->role === ChildMemberRole::Parent;
    }

    /**
     * Determine whether the user is an external observer of their linked child.
     */
    public function isObserver(): bool
    {
        return $this->activeMembership !== null && ! $this->isParent();
    }

    /**
     * Determine whether the user is the primary parent of the given child. Checked against the
     * database for that child, never inferred from the current child.
     */
    public function isParentOf(ChildProfile $child): bool
    {
        return $this->membershipFor($child)?->role === ChildMemberRole::Parent;
    }

    /**
     * Determine whether the user is an active member (parent or observer) of the given child.
     */
    public function isMemberOf(ChildProfile $child): bool
    {
        return $this->membershipFor($child) !== null;
    }

    /**
     * Determine whether the user may be linked to a child: to any new child, or to the given one
     * when they are not already a member of it. Administrators are never linked.
     */
    public function canJoinChild(?ChildProfile $child = null): bool
    {
        return ! $this->isAdmin() && ($child === null || ! $this->isMemberOf($child));
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
}
