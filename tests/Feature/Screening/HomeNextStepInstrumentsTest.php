<?php

use App\Actions\KnowledgeBase\ActivateInstrumentVersion;
use App\Actions\Screening\CompleteScreening;
use App\Actions\Screening\SaveScreeningAnswer;
use App\Actions\Screening\StartScreening;
use App\Enums\LikertAnswer;
use App\Enums\ScoringDirection;
use App\Models\Assessment;
use App\Models\ChecklistItem;
use App\Models\InstrumentVersion;
use App\Models\User;
use App\Services\Home\NextStep;
use App\Services\Notifications\NextStepNotices;
use App\Services\Screening\FollowupTracker;
use Database\Seeders\KnowledgeBaseSeeder;

beforeEach(function () {
    $this->seed(KnowledgeBaseSeeder::class);
});

function activateSeededAqChild(): void
{
    $aqChild = InstrumentVersion::query()->where('code', InstrumentVersion::AQ_CHILD)->firstOrFail();
    app(ActivateInstrumentVersion::class)->handle($aqChild, User::factory()->admin()->create());
}

/**
 * Complete an AQ-Child screening whose total reaches or misses the cut-off: every item
 * answered with its highest-scoring choice gives 123, with its lowest 0.
 */
function completedAqChild(User $parent, $child, bool $reachCutOff): Assessment
{
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);

    $draft->instrumentVersion->items()->get()->each(function (ChecklistItem $item) use ($draft, $reachCutOff): void {
        $agreeHigh = $item->scoring_direction === ScoringDirection::Agree;
        $answer = $agreeHigh === $reachCutOff ? LikertAnswer::DefinitelyAgree : LikertAnswer::DefinitelyDisagree;
        app(SaveScreeningAnswer::class)->handle($draft, $item->id, $answer);
    });

    return app(CompleteScreening::class)->handle($parent, $draft)->refresh();
}

function noticeKeys($child, User $parent): array
{
    $notices = app(NextStepNotices::class)->forParent($child, $child->ageInMonths(), $child->assessments()->inProgress()->with('instrumentVersion')->withCount('responses')->first(), 0, 0);

    return array_column($notices, 'key');
}

test('a toddler with no screening is offered the M-CHAT-R', function () {
    [$parent, $child] = parentWithChild(22);

    $step = app(NextStep::class)->for($child, 22, null);

    expect($step['kind'])->toBe('start')
        ->and($step['text'])->toContain('20 yes-or-no questions')
        ->and(noticeKeys($child, $parent))->toContain('first-screening');
});

test('a school-age child is told the AQ-Child is not available while it is a draft, without M-CHAT-R instructions', function () {
    [$parent, $child] = parentWithChild(96);

    $step = app(NextStep::class)->for($child, 96, null);

    expect($step['kind'])->toBe('observe')
        ->and($step['text'])->toContain('AQ-Child for children aged 6 to 12 years is not available yet')
        ->and($step['text'])->not->toContain('M-CHAT-R')
        ->and(noticeKeys($child, $parent))->toContain('not-eligible');
});

test('once active, a school-age child is offered the AQ-Child and a toddler still the M-CHAT-R', function () {
    activateSeededAqChild();
    [$parent, $schoolChild] = parentWithChild(96);
    [$otherParent, $toddler] = parentWithChild(22);

    $aqStep = app(NextStep::class)->for($schoolChild, 96, null);
    $mchatStep = app(NextStep::class)->for($toddler, 22, null);

    expect($aqStep['title'])->toContain('AQ-Child')
        ->and($aqStep['text'])->toContain('41 statements')
        ->and($mchatStep['text'])->toContain('20 yes-or-no questions');

    $this->actingAs($parent)->get(route('dashboard'))->assertOk()->assertSee('AQ-Child')->assertDontSee('Follow-Up interview');
});

test('an unfinished AQ-Child screening is resumed without a Follow-Up step', function () {
    activateSeededAqChild();
    [$parent, $child] = parentWithChild(96);
    $draft = app(StartScreening::class)->handle($parent, $child, InstrumentVersion::AQ_CHILD);
    app(SaveScreeningAnswer::class)->handle($draft, $draft->instrumentVersion->items()->first()->id, LikertAnswer::SlightlyAgree);

    $step = app(NextStep::class)->for($child, 96, $draft->refresh()->load('instrumentVersion')->loadCount('responses'));

    expect($step['kind'])->toBe('continue')
        ->and($step['title'])->toContain('AQ-Child')
        ->and($step['progress'])->toBe(['done' => 1, 'total' => 41])
        ->and(array_column($step['steps'], 'label'))->not->toContain('Follow-up');
});

test('an AQ-Child result at or above the cut-off asks the parent to share it with a doctor, never to book an M-CHAT-R/F Follow-Up', function () {
    activateSeededAqChild();
    [$parent, $child] = parentWithChild(96);
    $result = completedAqChild($parent, $child, reachCutOff: true);

    $step = app(NextStep::class)->for($child, 96, null);
    $keys = noticeKeys($child, $parent);

    expect($result->total_score)->toBe(123)
        ->and($step['kind'])->toBe('aq-share')
        ->and($keys)->toContain('aq-share')
        ->and($keys)->not->toContain('followup')
        ->and($keys)->not->toContain('referral')
        ->and(app(FollowupTracker::class)->statusFor($result)['label'])->toBe('Share the result with a doctor');
});

test('an AQ-Child result below the cut-off leads to observations, with no Follow-Up interview', function () {
    activateSeededAqChild();
    [$parent, $child] = parentWithChild(96);
    $result = completedAqChild($parent, $child, reachCutOff: false);

    expect($result->total_score)->toBe(0)
        ->and(app(NextStep::class)->for($child, 96, null)['kind'])->toBe('observe')
        ->and(app(FollowupTracker::class)->statusFor($result)['label'])->toBe('No Follow-Up interview');
});
