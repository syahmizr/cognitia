<?php

namespace App\Models;

use App\Enums\FactKey;
use App\Enums\RuleOperator;
use Database\Factories\RuleConditionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * @property int $id
 * @property int $rule_id
 * @property FactKey $fact_key
 * @property RuleOperator $operator
 * @property int|null $value_min
 * @property int|null $value_max
 * @property-read Rule $rule
 */
#[Fillable(['rule_id', 'fact_key', 'operator', 'value_min', 'value_max'])]
class RuleCondition extends Model
{
    /** @use HasFactory<RuleConditionFactory> */
    use HasFactory;

    /**
     * Conditions of a published rule set are frozen for reproducibility.
     */
    protected static function booted(): void
    {
        static::updating(function (RuleCondition $condition): void {
            if (! $condition->rule->ruleSet->isEditable()) {
                throw new LogicException('Conditions of a published rule set cannot be modified.');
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
            'fact_key' => FactKey::class,
            'operator' => RuleOperator::class,
            'value_min' => 'integer',
            'value_max' => 'integer',
        ];
    }

    /**
     * Get the rule the condition belongs to.
     *
     * @return BelongsTo<Rule, $this>
     */
    public function rule(): BelongsTo
    {
        return $this->belongsTo(Rule::class);
    }

    /**
     * Determine whether the condition holds for the given facts.
     *
     * @param  array<string, int>  $facts
     */
    public function isSatisfiedBy(array $facts): bool
    {
        $value = $facts[$this->fact_key->value] ?? null;

        if ($value === null) {
            return false;
        }

        return $this->operator->evaluate($value, $this->value_min, $this->value_max);
    }

    /**
     * Describe the condition in readable form.
     */
    public function describe(): string
    {
        return match ($this->operator) {
            RuleOperator::Between => sprintf('%s is %d–%d', $this->fact_key->label(), $this->value_min, $this->value_max),
            RuleOperator::LessThanOrEqual => sprintf('%s %s %d', $this->fact_key->label(), $this->operator->symbol(), $this->value_max),
            default => sprintf('%s %s %d', $this->fact_key->label(), $this->operator->symbol(), $this->value_min),
        };
    }
}
