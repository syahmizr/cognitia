<?php

namespace App\Models;

use App\Enums\AssessmentStatus;
use App\Enums\RiskLevel;
use App\Enums\ScreeningOutcome;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use LogicException;

/**
 * @property int $id
 * @property int $child_profile_id
 * @property int|null $completed_by_user_id
 * @property int $instrument_version_id
 * @property int|null $rule_set_id
 * @property AssessmentStatus $status
 * @property string|null $scoring_algorithm_version
 * @property int $child_age_months
 * @property int|null $total_score
 * @property RiskLevel|null $risk_level
 * @property ScreeningOutcome|null $outcome
 * @property int|null $recommendation_id
 * @property array{recommendation: array{title: string, explanation: string, recommendation_text: string}, fired_rules: array<int, array{code: string, name: string, statement: string, explanation: string, source_reference: string|null}>, failed_items: array<int, int>, instrument: array{code?: string, name: string, version_label: string, language?: string, copyright_notice: string}, rule_set: array{name: string, version_label: string}}|array{aq: array{total_score: int, max_score: int, cut_off: int, at_or_above_cut_off: bool, cut_off_source: string|null}, instrument: array{code: string, name: string, version_label: string, language: string, copyright_notice: string, source_reference: string|null}}|null $result_snapshot
 * @property Carbon|null $started_at
 * @property Carbon|null $completed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read ChildProfile $child
 * @property-read InstrumentVersion $instrumentVersion
 * @property-read RuleSet|null $ruleSet
 * @property-read FollowupResult|null $followupResult
 */
#[Fillable([
    'child_profile_id',
    'completed_by_user_id',
    'instrument_version_id',
    'rule_set_id',
    'status',
    'scoring_algorithm_version',
    'child_age_months',
    'total_score',
    'risk_level',
    'outcome',
    'recommendation_id',
    'result_snapshot',
    'started_at',
    'completed_at',
])]
class Assessment extends Model
{
    /**
     * Completed assessments are historical records and may never be modified.
     * In-progress (draft) assessments may be updated until they are submitted.
     */
    protected static function booted(): void
    {
        static::updating(function (Assessment $assessment): void {
            if ($assessment->getRawOriginal('status') === AssessmentStatus::Completed->value) {
                throw new LogicException('Completed assessments cannot be modified.');
            }
        });

        static::deleting(function (Assessment $assessment): void {
            if ($assessment->status === AssessmentStatus::Completed && $assessment->child()->exists()) {
                throw new LogicException('Completed assessments can only be removed together with the child profile.');
            }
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
            'status' => AssessmentStatus::class,
            'risk_level' => RiskLevel::class,
            'outcome' => ScreeningOutcome::class,
            'result_snapshot' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Scope the query to completed assessments.
     *
     * @param  Builder<Assessment>  $query
     */
    #[Scope]
    protected function completed(Builder $query): void
    {
        $query->where('status', AssessmentStatus::Completed);
    }

    /**
     * Scope the query to in-progress (draft) assessments.
     *
     * @param  Builder<Assessment>  $query
     */
    #[Scope]
    protected function inProgress(Builder $query): void
    {
        $query->where('status', AssessmentStatus::InProgress);
    }

    /**
     * Determine whether the assessment has been submitted and scored.
     */
    public function isCompleted(): bool
    {
        return $this->status === AssessmentStatus::Completed;
    }

    /**
     * Determine whether the Follow-Up results may be recorded for this assessment.
     */
    public function awaitsFollowup(): bool
    {
        return $this->isCompleted()
            && $this->outcome === ScreeningOutcome::FollowupRequired
            && ! $this->followupResult()->exists();
    }

    /**
     * Whether this is an AQ-Child screening (scored against a cut-off, with no risk level).
     */
    public function isAqChild(): bool
    {
        return $this->instrumentVersion->code === InstrumentVersion::AQ_CHILD;
    }

    /**
     * The highest score the instrument used could give, for showing "4/20" or "58/123".
     */
    public function maxScore(): int
    {
        return (int) ($this->result_snapshot['aq']['max_score'] ?? ($this->isAqChild() ? $this->instrumentVersion->maxScore() : 20));
    }

    /**
     * For a completed AQ-Child screening, whether the total reached the cut-off; null otherwise.
     */
    public function reachedAqCutOff(): ?bool
    {
        return isset($this->result_snapshot['aq']) ? (bool) $this->result_snapshot['aq']['at_or_above_cut_off'] : null;
    }

    /**
     * The questionnaire language the screening was answered in.
     */
    public function questionnaireLanguage(): string
    {
        return $this->result_snapshot['instrument']['language'] ?? $this->instrumentVersion->language;
    }

    /**
     * Get the outcome after taking the Follow-Up into account, if recorded.
     */
    public function finalOutcome(): ?ScreeningOutcome
    {
        return $this->followupResult->outcome ?? $this->outcome;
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

    /**
     * Get the recorded Follow-Up interview results.
     *
     * @return HasOne<FollowupResult, $this>
     */
    public function followupResult(): HasOne
    {
        return $this->hasOne(FollowupResult::class);
    }
}
