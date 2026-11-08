<?php

namespace App\Services\Inference;

use App\Enums\FactKey;
use App\Enums\RuleOperator;
use App\Models\Rule;
use App\Models\RuleCondition;
use App\Models\RuleSet;

/**
 * Verifies that a rule set is complete and unambiguous before it may be activated.
 *
 * Because every fact has a small finite domain, the validator checks every possible
 * combination of fact values and requires that exactly one rule fires for each.
 */
class RuleSetValidator
{
    public function __construct(private RuleEngine $engine) {}

    /**
     * Validate the rule set and return a list of human readable problems.
     *
     * @return array<int, string>
     */
    public function validate(RuleSet $ruleSet): array
    {
        $ruleSet->load('rules.conditions', 'rules.recommendation');

        $errors = [];

        if ($ruleSet->rules->isEmpty()) {
            return [__('The rule set has no rules.')];
        }

        foreach ($ruleSet->rules as $rule) {
            $errors = [...$errors, ...$this->validateRule($rule, $ruleSet)];
        }

        if ($errors !== []) {
            return $errors;
        }

        return $this->validateCoverage($ruleSet);
    }

    /**
     * Validate the structure of an individual rule.
     *
     * @return array<int, string>
     */
    private function validateRule(Rule $rule, RuleSet $ruleSet): array
    {
        $errors = [];

        if ($rule->conditions->isEmpty()) {
            $errors[] = __('Rule :code has no conditions.', ['code' => $rule->code]);
        }

        if ($rule->recommendation->rule_set_id !== $ruleSet->id) {
            $errors[] = __('Rule :code uses a recommendation from another rule set.', ['code' => $rule->code]);
        }

        foreach ($rule->conditions as $condition) {
            $problem = $this->validateCondition($condition);

            if ($problem !== null) {
                $errors[] = __('Rule :code: :problem', ['code' => $rule->code, 'problem' => $problem]);
            }
        }

        return $errors;
    }

    /**
     * Validate that a condition carries the values its operator needs.
     */
    private function validateCondition(RuleCondition $condition): ?string
    {
        return match ($condition->operator) {
            RuleOperator::Between => match (true) {
                $condition->value_min === null || $condition->value_max === null => 'a "between" condition needs a minimum and a maximum.',
                $condition->value_min > $condition->value_max => 'the minimum is greater than the maximum.',
                default => null,
            },
            RuleOperator::LessThanOrEqual => $condition->value_max === null ? 'a "≤" condition needs a maximum.' : null,
            default => $condition->value_min === null ? 'this condition needs a value.' : null,
        };
    }

    /**
     * Require that exactly one rule fires for every combination of fact values.
     *
     * @return array<int, string>
     */
    private function validateCoverage(RuleSet $ruleSet): array
    {
        [$minimumAge, $maximumAge] = FactKey::ChildAgeMonths->domain();
        [$minimumScore, $maximumScore] = FactKey::TotalScore->domain();

        $gaps = [];
        $overlaps = [];

        foreach (range($minimumScore, $maximumScore) as $score) {
            foreach (range($minimumAge, $maximumAge) as $age) {
                $facts = [FactKey::TotalScore->value => $score, FactKey::ChildAgeMonths->value => $age];

                $fired = $ruleSet->rules->filter(fn (Rule $rule): bool => $this->engine->fires($rule, $facts));

                if ($fired->isEmpty()) {
                    $gaps[] = sprintf('score %d, age %d', $score, $age);
                }

                if ($fired->count() > 1) {
                    $overlaps[$fired->pluck('code')->implode(' & ')][] = sprintf('score %d, age %d', $score, $age);
                }
            }
        }

        $errors = [];

        if ($gaps !== []) {
            $errors[] = __('No rule covers :count case(s), e.g. :example.', ['count' => count($gaps), 'example' => $gaps[0]]);
        }

        foreach ($overlaps as $codes => $cases) {
            $errors[] = __('Rules :codes overlap for :count case(s), e.g. :example.', ['codes' => $codes, 'count' => count($cases), 'example' => $cases[0]]);
        }

        return $errors;
    }
}
