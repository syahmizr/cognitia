<?php

namespace App\Models;

use App\Enums\ChildMemberRole;
use App\Enums\ChildSex;
use App\Enums\MembershipStatus;
use Carbon\CarbonInterface;
use Database\Factories\ChildProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $display_name
 * @property Carbon $date_of_birth
 * @property ChildSex|null $sex
 * @property string|null $care_setting
 * @property string|null $developmental_notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['display_name', 'date_of_birth', 'sex', 'care_setting', 'developmental_notes'])]
class ChildProfile extends Model
{
    /** @use HasFactory<ChildProfileFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'sex' => ChildSex::class,
        ];
    }

    /**
     * Get every membership (current and revoked) for the child.
     *
     * @return HasMany<ChildMember, $this>
     */
    public function members(): HasMany
    {
        return $this->hasMany(ChildMember::class);
    }

    /**
     * Get the currently active memberships for the child.
     *
     * @return HasMany<ChildMember, $this>
     */
    public function activeMembers(): HasMany
    {
        return $this->hasMany(ChildMember::class)->where('status', MembershipStatus::Active);
    }

    /**
     * Get the membership of the child's primary parent.
     *
     * @return HasOne<ChildMember, $this>
     */
    public function parentMembership(): HasOne
    {
        return $this->hasOne(ChildMember::class)->where('role', ChildMemberRole::Parent);
    }

    /**
     * Get the invitations sent for the child.
     *
     * @return HasMany<ChildInvitation, $this>
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(ChildInvitation::class);
    }

    /**
     * Get the observation reports submitted about the child.
     *
     * @return HasMany<ObservationReport, $this>
     */
    public function observationReports(): HasMany
    {
        return $this->hasMany(ObservationReport::class);
    }

    /**
     * Get the screening assessments completed for the child.
     *
     * @return HasMany<Assessment, $this>
     */
    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    /**
     * Get the professional appointments recorded for the child.
     *
     * @return HasMany<Appointment, $this>
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get the child's age in completed months.
     */
    public function ageInMonths(?CarbonInterface $at = null): int
    {
        return (int) floor($this->date_of_birth->diffInMonths($at ?? now()));
    }

    /**
     * The child's age in words: months while under two years old, since that is how the
     * M-CHAT-R's own age range reads, and whole years from two years old on, since that is
     * how both ordinary speech and the AQ-Child's age range read.
     */
    public static function ageLabel(int $ageInMonths): string
    {
        return $ageInMonths < 24
            ? trans_choice(':count month old|:count months old', $ageInMonths)
            : trans_choice(':count year old|:count years old', intdiv($ageInMonths, 12));
    }
}
