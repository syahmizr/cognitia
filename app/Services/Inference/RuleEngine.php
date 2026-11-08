<?php

namespace App\Services\Inference;

use App\Enums\FactKey;
use App\Enums\RuleStage;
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
 * executed as code. Rules belong to a stage (screening or follow-up) and only the
 * facts of that stage are accepted. Conflict resolution is by rule priority: the
 * first fired rule supplies the conclusion, while every fired rule is reported for
 * explanation.
 */
class RuleEngine
{
    /**
     * Infer a conclusion for the given stage from the facts using the rule set.
     *
     * @param  array<string, int>  $facts
     *
     * @throws InvalidArgumentException When a fact outside the stage's whitelist is supplied.
     * @throws RuntimeException When no rule fires.
     */
    public function infer(RuleSet $ruleSet, array $facts, RuleStage $stage = RuleStage::Screening): InferenceResult
    {
        $allowedFacts = array_map(fn (FactKey $fact): string => $fact->value, $stage->facts());

        foreach (array_keys($facts) as $factKey) {
            if (! in_array($factKey, $allowedFacts, true)) {
                throw new InvalidArgumentException("Fact [{$factKey}] is not allowed in the {$stage->value} stage.");
            }
        }

        $ruleSet->loadMissing('rules.conditions', 'rules.recommendation');

        $firedRules = $ruleSet->rules
            ->filter(fn (Rule $rule): bool => $rule->stage === $stage && $this->fires($rule, $facts))
            ->values();

        $conclusion = $firedRules->first();

        if ($conclusion === null) {
            throw new RuntimeException("No {$stage->value} rule in rule set [{$ruleSet->version_label}] matched the facts.");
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
