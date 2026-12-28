<?php

namespace App\Models;

use App\Enums\ResponseFormat;
use App\Enums\VersionStatus;
use Carbon\CarbonInterface;
use Database\Factories\InstrumentVersionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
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
 * @property string|null $source_reference
 * @property ResponseFormat $response_format
 * @property array{max_score?: int, cut_off?: int, item_score_max?: int, source?: string}|null $scoring_config
 * @property VersionStatus $status
 * @property Carbon|null $activated_at
 * @property Carbon|null $created_at
 */
#[Fillable([
    'code',
    'name',
    'language',
    'response_format',
    'version_label',
    'copyright_notice',
    'instructions',
    'min_age_months',
    'max_age_months',
    'scoring_config',
    'permission_reference',
    'source_reference',
    'status',
    'activated_at',
])]
class InstrumentVersion extends Model
{
    /** @use HasFactory<InstrumentVersionFactory> */
    use HasFactory;

    /**
     * Versions are yes/no unless created otherwise.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'response_format' => 'yes_no',
    ];

    /**
     * The instrument code of the M-CHAT-R screening checklist.
     */
    public const MCHAT_R = 'MCHAT-R';

    /**
     * The instrument code of the 41-item Malay AQ-Child.
     */
    public const AQ_CHILD = 'AQ-CHILD';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => VersionStatus::class,
            'response_format' => ResponseFormat::class,
            'scoring_config' => 'array',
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
     * Find the active version of the given instrument in the given questionnaire language.
     * Without a language, the version in the interface language is preferred, then Malay,
     * then any other language that is active.
     */
    public static function active(string $code = self::MCHAT_R, ?string $language = null): ?self
    {
        $query = static::query()->where('code', $code)->where('status', VersionStatus::Active);

        if ($language !== null) {
            return $query->where('language', $language)->first();
        }

        $versions = $query->get();

        return $versions->firstWhere('language', app()->getLocale())
            ?? $versions->firstWhere('language', 'ms')
            ?? $versions->first();
    }

    /**
     * Every active version of the given instrument, Malay first.
     *
     * @return EloquentCollection<int, static>
     */
    public static function activeVersionsOf(string $code): EloquentCollection
    {
        return static::query()
            ->where('code', $code)
            ->where('status', VersionStatus::Active)
            ->get()
            ->sortBy(fn (self $version): string => $version->language === 'ms' ? '0' : '1'.$version->language)
            ->values();
    }

    /**
     * The short name parents see, such as "M-CHAT-R" or "AQ-Child".
     */
    public function shortName(): string
    {
        return match ($this->code) {
            self::AQ_CHILD => 'AQ-Child',
            default => 'M-CHAT-R',
        };
    }

    /**
     * The instrument's age range in the unit that reads naturally for it: whole years for
     * the AQ-Child (ages 6 to 12), months for the M-CHAT-R (ages 16 to 30 months).
     */
    public function ageRangeLabel(): string
    {
        if ($this->code === self::AQ_CHILD) {
            return __(':min–:max years', ['min' => intdiv($this->min_age_months, 12), 'max' => intdiv($this->max_age_months, 12)]);
        }

        return __(':min–:max months', ['min' => $this->min_age_months, 'max' => $this->max_age_months]);
    }

    /**
     * The questionnaire language in words, in the interface language.
     */
    public function languageName(): string
    {
        return match ($this->language) {
            'en' => __('English'),
            'ms' => __('Bahasa Melayu'),
            default => strtoupper($this->language),
        };
    }

    /**
     * Whether the version is answered on the four-point agreement scale.
     */
    public function usesLikert(): bool
    {
        return $this->response_format === ResponseFormat::Likert4;
    }

    /**
     * The highest total score possible: one point per M-CHAT-R item, three per AQ-Child item.
     */
    public function maxScore(): int
    {
        return (int) ($this->scoring_config['max_score'] ?? $this->items()->count() * ($this->usesLikert() ? 3 : 1));
    }

    /**
     * The total score at or above which the AQ-Child result is reported as reaching the
     * validation study's cut-off, or null when none is configured.
     */
    public function cutOffScore(): ?int
    {
        return isset($this->scoring_config['cut_off']) ? (int) $this->scoring_config['cut_off'] : null;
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
