<?php

use App\Enums\ScreeningOutcome;
use App\Livewire\Assessments\RecordFollowup;
use App\Models\Assessment;
use App\Models\FollowupResult;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;

/**
 * Record Follow-Up results for a medium-risk screening, failing the given number of items.
 */
function recordFollowup(Assessment $assessment, int $failCount): Testable
{
    $itemIds = $assessment->responses()->where('is_risk', true)->pluck('checklist_item_id')->values();

    $results = $itemIds->mapWithKeys(fn (int $id, int $index) => [$id => $index < $failCount ? 'fail' : 'pass'])->all();

    return Livewire::actingAs($assessment->completedBy)->test(RecordFollowup::class, ['assessment' => $assessment])
        ->set('results', $results)
        ->set('interviewer_name', 'Dr. Example')
        ->set('confirmed', true)
        ->call('save');
}

test('the follow-up outcome follows the M-CHAT-R/F rule', function (int $failCount, ScreeningOutcome $expected, string $ruleCode) {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3, 4]);

    recordFollowup($assessment, $failCount)->assertHasNoErrors();

    $followup = FollowupResult::sole();

    expect($followup->fail_count)->toBe($failCount)
        ->and($followup->outcome)->toBe($expected)
        ->and($followup->result_snapshot['fired_rules'][0]['code'])->toBe($ruleCode)
        ->and($assessment->refresh()->finalOutcome())->toBe($expected)
        ->and($followup->itemResults()->count())->toBe(4);
})->with([
    'no items failed' => [0, ScreeningOutcome::ScreenNegative, 'R5-FU-NEGATIVE'],
    'one item failed' => [1, ScreeningOutcome::ScreenNegative, 'R5-FU-NEGATIVE'],
    'two items failed' => [2, ScreeningOutcome::ScreenPositive, 'R6-FU-POSITIVE'],
    'all items failed' => [4, ScreeningOutcome::ScreenPositive, 'R6-FU-POSITIVE'],
]);

test('every followed-up item needs a result', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3]);
    $firstItem = $assessment->responses()->where('is_risk', true)->value('checklist_item_id');

    Livewire::actingAs($parent)->test(RecordFollowup::class, ['assessment' => $assessment])
        ->set('results', [$firstItem => 'fail'])
        ->set('confirmed', true)
        ->call('save')
        ->assertHasErrors();

    expect(FollowupResult::count())->toBe(0);
});

test('follow-up results can only be recorded once', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3]);
    recordFollowup($assessment, 0);

    $this->actingAs($parent)->get(route('assessments.followup', $assessment))->assertForbidden();
});

test('follow-up cannot be recorded for low or high risk screenings', function (array $riskItems) {
    [$parent, $child] = parentWithChild(25);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, $riskItems);

    $this->actingAs($parent)->get(route('assessments.followup', $assessment))->assertForbidden();
})->with([
    'low risk' => [[1]],
    'high risk' => [[1, 2, 3, 4, 5, 6, 7, 8]],
]);

test('an observer cannot record follow-up results', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3]);

    $this->actingAs(observerOf($child))->get(route('assessments.followup', $assessment))->assertForbidden();
});
