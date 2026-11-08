<?php

namespace App\Services\Inference;

use App\Enums\FactKey;
use App\Enums\RuleOperator;
use App\Enums\RuleStage;
use App\Models\Rule;
use App\Models\RuleCondition;
use App\Models\RuleSet;
use Illuminate\Support\Collection;

/**
 * Verifies that a rule set is complete and unambiguous before it may be activated.
 *
 * Every fact has a small finite domain, so for each stage the validator checks every
 * possible combination of that stage's fact values and requires that exactly one
 * rule of the stage fires for each.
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

        if ($ruleSet->rules->isEmpty()) {
            return ['The rule set has no rules.'];
        }

        $errors = [];

        foreach ($ruleSet->rules as $rule) {
            $errors = [...$errors, ...$this->validateRule($rule, $ruleSet)];
        }

        if ($errors !== []) {
            return $errors;
        }

        foreach (RuleStage::cases() as $stage) {
            $rules = $ruleSet->rules->filter(fn (Rule $rule): bool => $rule->stage === $stage);

            if ($rules->isEmpty()) {
                $errors[] = sprintf('The rule set has no rules for %s.', $stage->label());

                continue;
            }

            $errors = [...$errors, ...$this->validateCoverage($rules, $stage)];
        }

        return $errors;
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
            $errors[] = sprintf('Rule %s has no conditions.', $rule->code);
        }

        if ($rule->recommendation->rule_set_id !== $ruleSet->id) {
            $errors[] = sprintf('Rule %s uses a recommendation from another rule set.', $rule->code);
        }

        foreach ($rule->conditions as $condition) {
            if (! in_array($condition->fact_key, $rule->stage->facts(), true)) {
                $errors[] = sprintf('Rule %s uses the fact "%s", which is not available in %s.', $rule->code, $condition->fact_key->label(), $rule->stage->label());
            }

            $problem = $this->validateCondition($condition);

            if ($problem !== null) {
                $errors[] = sprintf('Rule %s: %s', $rule->code, $problem);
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
     * Require that exactly one rule fires for every combination of the stage's fact values.
     *
     * @param  Collection<int, Rule>  $rules
     * @return array<int, string>
     */
    private function validateCoverage(Collection $rules, RuleStage $stage): array
    {
        $gaps = [];
        $overlaps = [];

        foreach ($this->combinations($stage->facts()) as $facts) {
            $fired = $rules->filter(fn (Rule $rule): bool => $this->engine->fires($rule, $facts));
            $case = $this->describeCase($facts);

            if ($fired->isEmpty()) {
                $gaps[] = $case;
            }

            if ($fired->count() > 1) {
                $overlaps[$fired->pluck('code')->implode(' & ')][] = $case;
            }
        }

        $errors = [];

        if ($gaps !== []) {
            $errors[] = sprintf('No rule covers %d case(s) in %s, e.g. %s.', count($gaps), $stage->label(), $gaps[0]);
        }

        foreach ($overlaps as $codes => $cases) {
            $errors[] = sprintf('Rules %s overlap for %d case(s), e.g. %s.', $codes, count($cases), $cases[0]);
        }

        return $errors;
    }

    /**
     * Build every combination of values for the given facts.
     *
     * @param  array<int, FactKey>  $facts
     * @return array<int, array<string, int>>
     */
    private function combinations(array $facts): array
    {
        $combinations = [[]];

        foreach ($facts as $fact) {
            [$minimum, $maximum] = $fact->domain();
            $next = [];

            foreach ($combinations as $combination) {
                foreach (range($minimum, $maximum) as $value) {
                    $next[] = [...$combination, $fact->value => $value];
                }
            }

            $combinations = $next;
        }

        return $combinations;
    }

    /**
     * Describe a fact combination for an error message.
     *
     * @param  array<string, int>  $facts
     */
    private function describeCase(array $facts): string
    {
        return collect($facts)
            ->map(fn (int $value, string $fact): string => match ($fact) {
                FactKey::TotalScore->value => "score {$value}",
                FactKey::ChildAgeMonths->value => "age {$value}",
                default => "{$value} items failed",
            })
            ->implode(', ');
    }
}
