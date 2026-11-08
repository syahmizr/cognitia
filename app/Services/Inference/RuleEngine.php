<?php

namespace App\Services\Inference;

use App\Enums\FactKey;
use App\Models\Rule;
use App\Models\RuleCondition;
use App\Models\RuleSet;
use InvalidArgumentException;
use RuntimeException;

/**
 * A data-driven, forward-chaining rule engine.
 *
 * Rules are stored as data (fact, whitelisted operator, values) and evaluated by
 * matching them against the working memory of facts. No rule content is ever
 * executed as code. Conflict resolution is by rule priority: the first fired rule
 * supplies the conclusion, while every fired rule is reported for explanation.
 */
class RuleEngine
{
    /**
     * Infer a conclusion from the given facts using the rule set.
     *
     * @param  array<string, int>  $facts
     *
     * @throws InvalidArgumentException When a fact outside the whitelist is supplied.
     * @throws RuntimeException When no rule fires.
     */
    public function infer(RuleSet $ruleSet, array $facts): InferenceResult
    {
        foreach (array_keys($facts) as $factKey) {
            if (FactKey::tryFrom($factKey) === null) {
                throw new InvalidArgumentException("Unknown fact [{$factKey}].");
            }
        }

        $ruleSet->loadMissing('rules.conditions', 'rules.recommendation');

        $firedRules = $ruleSet->rules
            ->filter(fn (Rule $rule): bool => $this->fires($rule, $facts))
            ->values();

        $conclusion = $firedRules->first();

        if ($conclusion === null) {
            throw new RuntimeException("No rule in rule set [{$ruleSet->version_label}] matched the facts.");
        }

        return new InferenceResult($conclusion, $firedRules, $facts);
    }

    /**
     * Determine whether every condition of the rule holds for the facts.
     *
     * @param  array<string, int>  $facts
     */
    public function fires(Rule $rule, array $facts): bool
    {
        if ($rule->conditions->isEmpty()) {
            return false;
        }

        return $rule->conditions->every(fn (RuleCondition $condition): bool => $condition->isSatisfiedBy($facts));
    }
}
