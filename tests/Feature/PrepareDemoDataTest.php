<?php

use App\Enums\FactKey;
use App\Enums\InvitationStatus;
use App\Models\Appointment;
use App\Models\ChildInvitation;
use App\Models\RuleSet;
use App\Models\User;
use App\Services\Inference\RuleSetValidator;
use Illuminate\Testing\PendingCommand;

const DRAFT_LABEL = 'v1.2 (draft for demonstration)';

/**
 * Run the command against the given parent and child.
 */
function prepareDemo(User $parent, string $observer = 'observer@cognitia.test'): PendingCommand
{
    return test()->artisan('cognitia:prepare-demo', [
        '--parent' => $parent->email,
        '--observer' => $observer,
    ]);
}

test('it creates a pending invitation, an upcoming appointment and a draft rule set', function () {
    activeKnowledgeBase();
    [$parent, $child] = parentWithChild();
    User::factory()->admin()->create();

    prepareDemo($parent)->assertSuccessful();

    $invitation = ChildInvitation::query()->where('email', 'observer@cognitia.test')->sole();
    expect($invitation->status)->toBe(InvitationStatus::Pending)
        ->and($invitation->isAcceptable())->toBeTrue()
        ->and($invitation->child_profile_id)->toBe($child->id);

    $appointment = Appointment::query()->sole();
    expect($appointment->child_profile_id)->toBe($child->id)
        ->and($appointment->scheduled_at->isBetween(now(), now()->addDays(2)))->toBeTrue()
        ->and($appointment->reminder_sent_at)->toBeNull();

    $draft = RuleSet::query()->where('version_label', DRAFT_LABEL)->sole();
    expect($draft->isEditable())->toBeTrue()
        ->and(RuleSet::active()->version_label)->not->toBe(DRAFT_LABEL);
});

test('the draft rule set has a coverage gap that the validator reports', function () {
    activeKnowledgeBase();
    [$parent] = parentWithChild();
    User::factory()->admin()->create();

    prepareDemo($parent)->assertSuccessful();

    $draft = RuleSet::query()->where('version_label', DRAFT_LABEL)->sole();

    $maximum = $draft->rules()->where('code', 'R3-MEDIUM')->sole()
        ->conditions()->where('fact_key', FactKey::TotalScore)->sole()->value_max;

    expect($maximum)->toBe(6);

    $problems = app(RuleSetValidator::class)->validate($draft);

    expect($problems)->not->toBeEmpty()
        ->and(implode(' ', $problems))->toContain('No rule covers');
});

test('running it twice changes nothing', function () {
    activeKnowledgeBase();
    [$parent] = parentWithChild();
    User::factory()->admin()->create();

    prepareDemo($parent)->assertSuccessful();
    prepareDemo($parent)->assertSuccessful();

    expect(ChildInvitation::query()->where('status', InvitationStatus::Pending)->count())->toBe(1)
        ->and(Appointment::query()->count())->toBe(1)
        ->and(RuleSet::query()->where('version_label', DRAFT_LABEL)->count())->toBe(1);
});

test('it never changes the active rule set', function () {
    [, $ruleSet] = activeKnowledgeBase();
    [$parent] = parentWithChild();
    User::factory()->admin()->create();

    prepareDemo($parent)->assertSuccessful();

    expect(RuleSet::active()->id)->toBe($ruleSet->id)
        ->and($ruleSet->refresh()->rules()->where('code', 'R3-MEDIUM')->sole()
            ->conditions()->where('fact_key', FactKey::TotalScore)->sole()->value_max)->toBe(7);
});

test('it fails clearly when the parent account does not exist', function () {
    test()->artisan('cognitia:prepare-demo', ['--parent' => 'nobody@cognitia.test'])
        ->expectsOutputToContain('No account found')
        ->assertFailed();
});
