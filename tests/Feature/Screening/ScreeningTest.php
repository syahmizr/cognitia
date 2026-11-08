<?php

use App\Actions\Screening\CompleteScreening;
use App\Enums\AssessmentStatus;
use App\Enums\RiskLevel;
use App\Enums\ScreeningOutcome;
use App\Livewire\Screening\ScreeningOverview;
use App\Livewire\Screening\ScreeningQuestionnaire;
use App\Models\Assessment;
use App\Models\AssessmentResponse;
use App\Models\RuleSet;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;

test('the parent starts a screening, which is saved as a draft', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->set('confirmed', true)
        ->call('start')
        ->assertRedirect(route('screening.show', Assessment::sole()));

    expect(Assessment::sole())
        ->status->toBe(AssessmentStatus::InProgress)
        ->child_profile_id->toBe($child->id)
        ->child_age_months->toBe(22);
});

test('starting requires confirming the respondent instructions', function () {
    [$parent] = parentWithChild(22);
    activeKnowledgeBase();

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->call('start')
        ->assertHasErrors(['confirmed' => 'accepted']);

    expect(Assessment::count())->toBe(0);
});

test('starting again resumes the unfinished draft instead of creating a duplicate', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [], 5);

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->call('start')
        ->assertRedirect(route('screening.show', $draft));

    expect(Assessment::count())->toBe(1);
});

test('questions are shown one at a time in the official order and answers are saved immediately', function () {
    [$parent, $child] = parentWithChild(22);
    [$instrument] = activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [], 0);
    $items = $instrument->items()->get();

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->assertSee($items[0]->question_text)
        ->assertDontSee($items[1]->question_text)
        ->call('answer', 'yes')
        ->assertSet('position', 1)
        ->assertSee($items[1]->question_text);

    expect(AssessmentResponse::sole())
        ->checklist_item_id->toBe($items[0]->id)
        ->is_risk->toBeNull();
});

test('resuming opens the first unanswered question', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [], 7);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->assertSet('position', 7)
        ->assertSet('reviewing', false);
});

test('an invalid answer value is rejected', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [], 0);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->call('answer', 'maybe')
        ->assertHasErrors('value');

    expect(AssessmentResponse::count())->toBe(0);
});

test('submitting scores the answers, runs the rules and stores an explained result', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [1, 2, 3, 4]);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->assertSet('reviewing', true)
        ->call('submit')
        ->assertRedirect(route('assessments.show', $draft));

    $assessment = $draft->refresh();

    expect($assessment->status)->toBe(AssessmentStatus::Completed)
        ->and($assessment->total_score)->toBe(4)
        ->and($assessment->risk_level)->toBe(RiskLevel::Medium)
        ->and($assessment->outcome)->toBe(ScreeningOutcome::FollowupRequired)
        ->and($assessment->scoring_algorithm_version)->not->toBeNull()
        ->and($assessment->responses()->where('is_risk', true)->count())->toBe(4)
        ->and($assessment->ruleMatches()->sole()->rule->code)->toBe('R3-MEDIUM')
        ->and($assessment->result_snapshot['failed_items'])->toBe([1, 2, 3, 4]);
});

test('an incomplete screening cannot be submitted', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [], 19);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->call('submit')
        ->assertHasErrors('answers');

    expect($draft->refresh()->status)->toBe(AssessmentStatus::InProgress);
});

test('a screening cannot be submitted twice', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, []);

    app(CompleteScreening::class)->handle($parent, $assessment);
})->throws(ValidationException::class);

test('a child outside the 16 to 30 month range cannot start the screening', function (int $age) {
    [$parent] = parentWithChild($age);
    activeKnowledgeBase();

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->set('confirmed', true)
        ->call('start')
        ->assertHasErrors('screening');

    expect(Assessment::count())->toBe(0);
})->with([15, 31]);

test('a child at the edges of the age range can start the screening', function (int $age) {
    [$parent] = parentWithChild($age);
    activeKnowledgeBase();

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->set('confirmed', true)
        ->call('start')
        ->assertHasNoErrors();

    expect(Assessment::count())->toBe(1);
})->with([16, 30]);

test('the parent can discard an unfinished draft', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    draftScreening($parent, $child, [], 3);

    Livewire::actingAs($parent)->test(ScreeningOverview::class)->call('discard');

    expect(Assessment::count())->toBe(0)
        ->and(AssessmentResponse::count())->toBe(0);
});

test('an observer cannot open the screening or a draft', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [], 2);
    $observer = observerOf($child);

    $this->actingAs($observer)->get(route('screening.create'))->assertForbidden();
    $this->actingAs($observer)->get(route('screening.show', $draft))->assertForbidden();
});

test('another parent cannot open a draft by changing its id', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [], 2);
    [$otherParent] = parentWithChild(22);

    $this->actingAs($otherParent)->get(route('screening.show', $draft))->assertForbidden();
});

test('only the child\'s parent can view a screening result', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, []);
    [$otherParent] = parentWithChild();

    $this->actingAs($parent)->get(route('assessments.show', $assessment))->assertOk();
    $this->actingAs(observerOf($child))->get(route('assessments.show', $assessment))->assertForbidden();
    $this->actingAs($otherParent)->get(route('assessments.show', $assessment))->assertForbidden();
});

test('a stored result is unchanged after a new rule set is activated', function () {
    [$parent, $child] = parentWithChild(22);
    [, $ruleSet] = activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3]);

    RuleSet::query()->whereKey($ruleSet->id)->update(['status' => 'retired']);
    RuleSet::factory()->active()->withOfficialRules()->create();

    $assessment->refresh();

    expect($assessment->rule_set_id)->toBe($ruleSet->id)
        ->and($assessment->result_snapshot['recommendation']['title'])->toBe('Medium risk: follow-up interview required');
});

test('a completed assessment and its responses cannot be modified', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, []);

    expect(fn () => $assessment->update(['total_score' => 5]))->toThrow(LogicException::class)
        ->and(fn () => $assessment->responses()->first()->update(['answer' => 'no']))->toThrow(LogicException::class);
});
