<?php

namespace App\Models;

use App\Enums\ChildMemberRole;
use App\Enums\MembershipStatus;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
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

        return $this->activeMembership?->role->label() ?? __('Not linked');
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
     * Get the user's single active child membership.
     *
     * @return HasOne<ChildMember, $this>
     */
    public function activeMembership(): HasOne
    {
        return $this->hasOne(ChildMember::class)->where('status', MembershipStatus::Active);
    }

    /**
     * Get the one child the user is currently linked to.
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
     * Determine whether the user is the primary parent of the given child.
     */
    public function isParentOf(ChildProfile $child): bool
    {
        return $this->isParent() && $this->activeMembership?->child_profile_id === $child->id;
    }

    /**
     * Determine whether the user is an active member (parent or observer) of the given child.
     */
    public function isMemberOf(ChildProfile $child): bool
    {
        return $this->activeMembership?->child_profile_id === $child->id;
    }

    /**
     * Determine whether the user may still be linked to a child.
     */
    public function canJoinChild(): bool
    {
        return ! $this->isAdmin() && ! $this->activeMembership()->exists();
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
