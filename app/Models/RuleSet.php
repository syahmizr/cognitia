<?php

namespace App\Models;

use App\Enums\VersionStatus;
use Database\Factories\RuleSetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $instrument_code
 * @property string $name
 * @property string $version_label
 * @property string|null $source_reference
 * @property VersionStatus $status
 * @property int|null $approved_by_user_id
 * @property Carbon|null $activated_at
 * @property Carbon|null $created_at
 */
#[Fillable([
    'instrument_code',
    'name',
    'version_label',
    'source_reference',
    'status',
    'approved_by_user_id',
    'activated_at',
])]
class RuleSet extends Model
{
    /** @use HasFactory<RuleSetFactory> */
    use HasFactory;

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
     * Get the rules in evaluation order.
     *
     * @return HasMany<Rule, $this>
     */
    public function rules(): HasMany
    {
        return $this->hasMany(Rule::class)->orderBy('priority')->orderBy('id');
    }

    /**
     * Get the recommendations used by the rules.
     *
     * @return HasMany<Recommendation, $this>
     */
    public function recommendations(): HasMany
    {
        return $this->hasMany(Recommendation::class);
    }

    /**
     * Get the administrator who activated the rule set.
     *
     * @return BelongsTo<User, $this>
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    /**
     * Get the assessments evaluated with the rule set.
     *
     * @return HasMany<Assessment, $this>
     */
    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    /**
     * Find the active rule set for the given instrument.
     */
    public static function active(string $instrumentCode = InstrumentVersion::MCHAT_R): ?self
    {
        return static::query()
            ->where('instrument_code', $instrumentCode)
            ->where('status', VersionStatus::Active)
            ->first();
    }

    /**
     * Determine whether the rule set may still be edited.
     */
    public function isEditable(): bool
    {
        return $this->status === VersionStatus::Draft;
    }
}
