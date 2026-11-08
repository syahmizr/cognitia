<?php

use App\Enums\RiskLevel;
use App\Enums\ScreeningOutcome;
use App\Livewire\Screening\ScreeningQuestionnaire;
use App\Models\Assessment;
use App\Models\RuleSet;
use Livewire\Livewire;

test('the parent completes the screening and receives a stored, explained result', function () {
    [$parent, $child] = parentWithChild(22);
    [$instrument] = activeKnowledgeBase();

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class)
        ->set('answers', answersWithRiskItems($instrument, [1, 2, 3, 4]))
        ->call('submit')
        ->assertHasNoErrors();

    $assessment = Assessment::sole();

    expect($assessment->child_profile_id)->toBe($child->id)
        ->and($assessment->total_score)->toBe(4)
        ->and($assessment->risk_level)->toBe(RiskLevel::Medium)
        ->and($assessment->outcome)->toBe(ScreeningOutcome::FollowupRequired)
        ->and($assessment->responses()->count())->toBe(20)
        ->and($assessment->ruleMatches()->sole()->rule->code)->toBe('R3-MEDIUM')
        ->and($assessment->result_snapshot['failed_items'])->toBe([1, 2, 3, 4]);
});

test('the screening requires every question to be answered', function () {
    [$parent] = parentWithChild(22);
    [$instrument] = activeKnowledgeBase();
    $answers = answersWithRiskItems($instrument, []);
    array_pop($answers);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class)
        ->set('answers', $answers)
        ->call('submit')
        ->assertHasErrors();

    expect(Assessment::count())->toBe(0);
});

test('a child outside the 16 to 30 month range cannot be screened', function () {
    [$parent] = parentWithChild(31);
    [$instrument] = activeKnowledgeBase();

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class)
        ->set('answers', answersWithRiskItems($instrument, []))
        ->call('submit')
        ->assertHasErrors('answers');

    expect(Assessment::count())->toBe(0);
});

test('an observer cannot open the screening questionnaire', function () {
    [, $child] = parentWithChild();
    activeKnowledgeBase();

    $this->actingAs(observerOf($child))->get(route('screening.create'))->assertForbidden();
});

test('only the child\'s parent can view a screening result', function () {
    [$parent, $child] = parentWithChild(22);
    [$instrument] = activeKnowledgeBase();
    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class)
        ->set('answers', answersWithRiskItems($instrument, []))
        ->call('submit');
    $assessment = Assessment::sole();
    [$otherParent] = parentWithChild();

    $this->actingAs($parent)->get(route('assessments.show', $assessment))->assertOk();
    $this->actingAs(observerOf($child))->get(route('assessments.show', $assessment))->assertForbidden();
    $this->actingAs($otherParent)->get(route('assessments.show', $assessment))->assertForbidden();
});

test('a stored result is unchanged after a new rule set is activated', function () {
    [$parent] = parentWithChild(22);
    [$instrument, $ruleSet] = activeKnowledgeBase();
    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class)
        ->set('answers', answersWithRiskItems($instrument, [1, 2, 3]))
        ->call('submit');

    RuleSet::query()->whereKey($ruleSet->id)->update(['status' => 'retired']);
    RuleSet::factory()->active()->withOfficialRules()->create();

    $assessment = Assessment::sole();

    expect($assessment->rule_set_id)->toBe($ruleSet->id)
        ->and($assessment->result_snapshot['recommendation']['title'])->toBe('Medium risk: follow-up interview required');
});

test('a completed assessment cannot be modified', function () {
    [$parent] = parentWithChild(22);
    [$instrument] = activeKnowledgeBase();
    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class)
        ->set('answers', answersWithRiskItems($instrument, []))
        ->call('submit');

    Assessment::sole()->update(['total_score' => 5]);
})->throws(LogicException::class);
