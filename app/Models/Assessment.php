<?php

namespace App\Models;

use App\Enums\RiskLevel;
use App\Enums\ScreeningOutcome;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use LogicException;

/**
 * @property int $id
 * @property int $child_profile_id
 * @property int|null $completed_by_user_id
 * @property int $instrument_version_id
 * @property int $rule_set_id
 * @property int $child_age_months
 * @property int $total_score
 * @property RiskLevel $risk_level
 * @property ScreeningOutcome $outcome
 * @property int $recommendation_id
 * @property array{recommendation: array{title: string, explanation: string, recommendation_text: string}, fired_rules: array<int, array{code: string, name: string, statement: string, explanation: string, source_reference: string|null}>, failed_items: array<int, int>, instrument: array{name: string, version_label: string, copyright_notice: string}, rule_set: array{name: string, version_label: string}} $result_snapshot
 * @property Carbon $completed_at
 * @property-read ChildProfile $child
 * @property-read InstrumentVersion $instrumentVersion
 * @property-read RuleSet $ruleSet
 */
#[Fillable([
    'child_profile_id',
    'completed_by_user_id',
    'instrument_version_id',
    'rule_set_id',
    'child_age_months',
    'total_score',
    'risk_level',
    'outcome',
    'recommendation_id',
    'result_snapshot',
    'completed_at',
])]
class Assessment extends Model
{
    /**
     * Completed assessments are historical records and may never be modified.
     */
    protected static function booted(): void
    {
        static::updating(function (): never {
            throw new LogicException('Completed assessments cannot be modified.');
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'risk_level' => RiskLevel::class,
            'outcome' => ScreeningOutcome::class,
            'result_snapshot' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the child that was screened.
     *
     * @return BelongsTo<ChildProfile, $this>
     */
    public function child(): BelongsTo
    {
        return $this->belongsTo(ChildProfile::class, 'child_profile_id');
    }

    /**
     * Get the parent who completed the screening.
     *
     * @return BelongsTo<User, $this>
     */
    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by_user_id');
    }

    /**
     * Get the instrument version used.
     *
     * @return BelongsTo<InstrumentVersion, $this>
     */
    public function instrumentVersion(): BelongsTo
    {
        return $this->belongsTo(InstrumentVersion::class);
    }

    /**
     * Get the rule set used for inference.
     *
     * @return BelongsTo<RuleSet, $this>
     */
    public function ruleSet(): BelongsTo
    {
        return $this->belongsTo(RuleSet::class);
    }

    /**
     * Get the recommendation produced.
     *
     * @return BelongsTo<Recommendation, $this>
     */
    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class);
    }

    /**
     * Get the individual item responses.
     *
     * @return HasMany<AssessmentResponse, $this>
     */
    public function responses(): HasMany
    {
        return $this->hasMany(AssessmentResponse::class);
    }

    /**
     * Get the rules that fired during inference.
     *
     * @return HasMany<AssessmentRuleMatch, $this>
     */
    public function ruleMatches(): HasMany
    {
        return $this->hasMany(AssessmentRuleMatch::class)->orderBy('fired_order');
    }
}
