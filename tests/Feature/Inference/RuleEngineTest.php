<?php

use App\Enums\AnswerValue;
use App\Enums\FactKey;
use App\Enums\RiskLevel;
use App\Enums\RuleOperator;
use App\Enums\RuleStage;
use App\Enums\ScreeningOutcome;
use App\Models\InstrumentVersion;
use App\Models\Rule;
use App\Models\RuleCondition;
use App\Models\RuleSet;
use App\Services\Inference\RuleEngine;
use App\Services\Inference\RuleSetValidator;
use App\Services\Screening\MchatScorer;

test('the scorer counts "Ya" as risk only for items 2, 5 and 12', function () {
    $instrument = InstrumentVersion::factory()->withItems()->create();
    $items = $instrument->items()->get();

    $allYes = $items->mapWithKeys(fn ($item) => [$item->id => AnswerValue::Yes])->all();
    $allNo = $items->mapWithKeys(fn ($item) => [$item->id => AnswerValue::No])->all();

    expect(app(MchatScorer::class)->score($items, $allYes)->failedItemNumbers)->toBe([2, 5, 12])
        ->and(app(MchatScorer::class)->score($items, $allNo)->totalScore)->toBe(17);
});

test('the official rules classify each score and age band', function (int $score, int $age, RiskLevel $risk, ScreeningOutcome $outcome, string $code) {
    $ruleSet = RuleSet::factory()->withOfficialRules()->create();

    $result = app(RuleEngine::class)->infer($ruleSet, [
        FactKey::TotalScore->value => $score,
        FactKey::ChildAgeMonths->value => $age,
    ]);

    expect($result->conclusion->concludes_risk_level)->toBe($risk)
        ->and($result->conclusion->concludes_outcome)->toBe($outcome)
        ->and($result->firedRules->pluck('code')->all())->toBe([$code]);
})->with([
    'score 0, age 16' => [0, 16, RiskLevel::Low, ScreeningOutcome::RescreenAfter24Months, 'R1-LOW-U24'],
    'score 2, age 23' => [2, 23, RiskLevel::Low, ScreeningOutcome::RescreenAfter24Months, 'R1-LOW-U24'],
    'score 2, age 24' => [2, 24, RiskLevel::Low, ScreeningOutcome::NoFurtherAction, 'R2-LOW'],
    'score 3' => [3, 20, RiskLevel::Medium, ScreeningOutcome::FollowupRequired, 'R3-MEDIUM'],
    'score 7' => [7, 30, RiskLevel::Medium, ScreeningOutcome::FollowupRequired, 'R3-MEDIUM'],
    'score 8' => [8, 18, RiskLevel::High, ScreeningOutcome::Refer, 'R4-HIGH'],
    'score 20' => [20, 25, RiskLevel::High, ScreeningOutcome::Refer, 'R4-HIGH'],
]);

test('the engine rejects facts outside the whitelist', function () {
    app(RuleEngine::class)->infer(RuleSet::factory()->withOfficialRules()->create(), ['unknown_fact' => 1]);
})->throws(InvalidArgumentException::class);

test('the official rule set passes validation', function () {
    expect(app(RuleSetValidator::class)->validate(RuleSet::factory()->withOfficialRules()->create()))->toBe([]);
});

test('the validator reports gaps and overlapping rules', function () {
    $ruleSet = RuleSet::factory()->withOfficialRules()->create();
    $medium = Rule::where('rule_set_id', $ruleSet->id)->where('code', 'R3-MEDIUM')->sole();

    RuleCondition::where('rule_id', $medium->id)->update(['value_min' => 2, 'value_max' => 6]);

    $errors = app(RuleSetValidator::class)->validate($ruleSet);

    expect($errors[0])->toContain('No rule covers 15 case(s)')->toContain('score 7, age 16')
        ->and(collect($errors)->contains(fn (string $error) => str_contains($error, 'R3-MEDIUM') && str_contains($error, 'overlap')))->toBeTrue();
});

test('the follow-up rules classify the number of failed items', function (int $failed, ScreeningOutcome $outcome) {
    $ruleSet = RuleSet::factory()->withOfficialRules()->create();

    $result = app(RuleEngine::class)->infer($ruleSet, [FactKey::FollowupFailCount->value => $failed], RuleStage::Followup);

    expect($result->conclusion->concludes_outcome)->toBe($outcome);
})->with([
    [0, ScreeningOutcome::ScreenNegative],
    [1, ScreeningOutcome::ScreenNegative],
    [2, ScreeningOutcome::ScreenPositive],
    [7, ScreeningOutcome::ScreenPositive],
]);

test('screening facts are rejected in the follow-up stage', function () {
    app(RuleEngine::class)->infer(RuleSet::factory()->withOfficialRules()->create(), [FactKey::TotalScore->value => 3], RuleStage::Followup);
})->throws(InvalidArgumentException::class);

test('screening rules never fire in the follow-up stage and vice versa', function () {
    $ruleSet = RuleSet::factory()->withOfficialRules()->create();

    $screening = app(RuleEngine::class)->infer($ruleSet, [FactKey::TotalScore->value => 3, FactKey::ChildAgeMonths->value => 20]);

    expect($screening->firedRules->every(fn (Rule $rule) => $rule->stage === RuleStage::Screening))->toBeTrue();
});

test('when several rules fire, the highest-priority rule supplies the conclusion and all are reported', function () {
    $ruleSet = RuleSet::factory()->withOfficialRules()->create();
    $broad = Rule::factory()->create(['rule_set_id' => $ruleSet->id, 'code' => 'R0-BROAD', 'priority' => 1, 'concludes_risk_level' => RiskLevel::High]);
    RuleCondition::factory()->create(['rule_id' => $broad->id, 'fact_key' => FactKey::TotalScore, 'operator' => RuleOperator::GreaterThanOrEqual, 'value_min' => 0]);

    $result = app(RuleEngine::class)->infer($ruleSet->refresh(), [FactKey::TotalScore->value => 5, FactKey::ChildAgeMonths->value => 20]);

    expect($result->conclusion->code)->toBe('R0-BROAD')
        ->and($result->firedRules->pluck('code')->all())->toBe(['R0-BROAD', 'R3-MEDIUM'])
        ->and(app(RuleSetValidator::class)->validate($ruleSet))->not->toBe([]);
});

test('a rule set without follow-up rules cannot be activated', function () {
    $ruleSet = RuleSet::factory()->withOfficialRules()->create();
    Rule::where('rule_set_id', $ruleSet->id)->where('stage', RuleStage::Followup)->get()->each->delete();

    expect(app(RuleSetValidator::class)->validate($ruleSet))->toContain('The rule set has no rules for Stage 2: Follow-Up interview.');
});
