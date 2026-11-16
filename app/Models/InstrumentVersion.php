<?php

namespace App\Models;

use App\Enums\VersionStatus;
use Carbon\CarbonInterface;
use Database\Factories\InstrumentVersionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $code
 * @property string $name
 * @property string $language
 * @property string $version_label
 * @property string $copyright_notice
 * @property string|null $instructions
 * @property int $min_age_months
 * @property int $max_age_months
 * @property string|null $permission_reference
 * @property VersionStatus $status
 * @property Carbon|null $activated_at
 * @property Carbon|null $created_at
 */
#[Fillable([
    'code',
    'name',
    'language',
    'version_label',
    'copyright_notice',
    'instructions',
    'min_age_months',
    'max_age_months',
    'permission_reference',
    'status',
    'activated_at',
])]
class InstrumentVersion extends Model
{
    /** @use HasFactory<InstrumentVersionFactory> */
    use HasFactory;

    /**
     * The instrument code of the M-CHAT-R screening checklist.
     */
    public const MCHAT_R = 'MCHAT-R';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => VersionStatus::class,
            'activated_at' => 'datetime',
        ];
    }

    /**
     * Get the checklist items in their official order.
     *
     * @return HasMany<ChecklistItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ChecklistItem::class)->orderBy('item_number');
    }

    /**
     * Get the assessments completed using this version.
     *
     * @return HasMany<Assessment, $this>
     */
    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    /**
     * Find the active version of the given instrument.
     */
    public static function active(string $code = self::MCHAT_R): ?self
    {
        return static::query()
            ->where('code', $code)
            ->where('status', VersionStatus::Active)
            ->first();
    }

    /**
     * Determine whether the version (and its items) may still be edited.
     */
    public function isEditable(): bool
    {
        return $this->status === VersionStatus::Draft;
    }

    /**
     * Get the calendar dates during which the child is within the instrument's age range.
     *
     * The child is eligible from the day they complete the minimum number of months until
     * the day before they complete one month more than the maximum.
     *
     * @return array{from: CarbonInterface, until: CarbonInterface}
     */
    public function eligibilityWindowFor(ChildProfile $child): array
    {
        return [
            'from' => $child->date_of_birth->copy()->addMonthsNoOverflow($this->min_age_months),
            'until' => $child->date_of_birth->copy()->addMonthsNoOverflow($this->max_age_months + 1)->subDay(),
        ];
    }

    /**
     * Determine whether a child of the given age may be screened with this version.
     */
    public function acceptsAge(int $ageInMonths): bool
    {
        return $ageInMonths >= $this->min_age_months && $ageInMonths <= $this->max_age_months;
    }
}
