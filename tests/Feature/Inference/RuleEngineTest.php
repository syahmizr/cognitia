<?php

use App\Enums\AnswerValue;
use App\Enums\FactKey;
use App\Enums\RiskLevel;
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

    expect($errors[0])->toContain('No rule covers 15 case(s), e.g. score 7')
        ->and(collect($errors)->contains(fn (string $error) => str_contains($error, 'R3-MEDIUM') && str_contains($error, 'overlap')))->toBeTrue();
});
