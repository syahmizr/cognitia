<?php

namespace App\Models;

use App\Enums\RiskLevel;
use App\Enums\RuleStage;
use App\Enums\ScreeningOutcome;
use Database\Factories\RuleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

/**
 * @property int $id
 * @property int $rule_set_id
 * @property string $code
 * @property string $name
 * @property RuleStage $stage
 * @property int $priority
 * @property RiskLevel $concludes_risk_level
 * @property ScreeningOutcome $concludes_outcome
 * @property int $recommendation_id
 * @property string $explanation
 * @property string|null $source_reference
 * @property-read RuleSet $ruleSet
 * @property-read Recommendation $recommendation
 */
#[Fillable([
    'rule_set_id',
    'code',
    'name',
    'stage',
    'priority',
    'concludes_risk_level',
    'concludes_outcome',
    'recommendation_id',
    'explanation',
    'source_reference',
])]
class Rule extends Model
{
    /** @use HasFactory<RuleFactory> */
    use HasFactory;

    /**
     * Rules of a published rule set are frozen for reproducibility.
     */
    protected static function booted(): void
    {
        static::updating(function (Rule $rule): void {
            if (! $rule->ruleSet->isEditable()) {
                throw new LogicException('Rules of a published rule set cannot be modified.');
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
            'stage' => RuleStage::class,
            'concludes_risk_level' => RiskLevel::class,
            'concludes_outcome' => ScreeningOutcome::class,
        ];
    }

    /**
     * Get the rule set the rule belongs to.
     *
     * @return BelongsTo<RuleSet, $this>
     */
    public function ruleSet(): BelongsTo
    {
        return $this->belongsTo(RuleSet::class);
    }

    /**
     * Get the recommendation produced when the rule fires.
     *
     * @return BelongsTo<Recommendation, $this>
     */
    public function recommendation(): BelongsTo
    {
        return $this->belongsTo(Recommendation::class);
    }

    /**
     * Get the IF conditions, all of which must hold for the rule to fire.
     *
     * @return HasMany<RuleCondition, $this>
     */
    public function conditions(): HasMany
    {
        return $this->hasMany(RuleCondition::class);
    }

    /**
     * Describe the rule as a readable IF-THEN statement.
     */
    public function describe(): string
    {
        $conditions = $this->conditions->map(fn (RuleCondition $condition): string => $condition->describe())->implode(' AND ');

        $conclusion = $this->stage === RuleStage::Followup
            ? $this->concludes_outcome->label()
            : $this->concludes_risk_level->label().', '.$this->concludes_outcome->label();

        return sprintf('IF %s THEN %s', $conditions, $conclusion);
    }
}
