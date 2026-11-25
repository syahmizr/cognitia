<?php

use App\Models\ChildInvitation;
use App\Models\ObservationPrompt;
use App\Models\ObservationReport;
use App\Models\User;

test('every parent page renders with real data', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    ObservationPrompt::factory()->count(2)->create();
    $observer = observerOf($child);
    ChildInvitation::factory()->create(['child_profile_id' => $child->id]);
    $report = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $observer->id]);
    $medium = completedScreening($parent, $child, [1, 2, 3, 4]);
    $draft = draftScreening($parent, $child, [], 3);

    $this->actingAs($parent);

    foreach ([
        route('dashboard'),
        route('child.show'),
        route('child.edit'),
        route('child.members'),
        route('observations.index'),
        route('observations.create'),
        route('observations.show', $report),
        route('screening.create'),
        route('screening.show', $draft),
        route('assessments.index'),
        route('assessments.show', $medium),
        route('assessments.followup', $medium),
        route('appointments.index'),
        route('child.history'),
        route('observations.compare'),
        route('child.report'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('every observer page renders', function () {
    [, $child] = parentWithChild(22);
    $observer = observerOf($child);
    $report = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $observer->id]);

    $this->actingAs($observer);

    foreach ([route('dashboard'), route('observations.index'), route('observations.create'), route('observations.show', $report)] as $url) {
        $this->get($url)->assertOk();
    }
});

test('every administrator page renders', function () {
    [$instrument, $ruleSet] = activeKnowledgeBase();
    ObservationPrompt::factory()->create();

    $this->actingAs(User::factory()->admin()->create());

    foreach ([
        route('admin.dashboard'),
        route('admin.users.index'),
        route('admin.audit-log'),
        route('admin.instruments.index'),
        route('admin.instruments.show', $instrument),
        route('admin.rule-sets.index'),
        route('admin.rule-sets.show', $ruleSet),
        route('admin.observation-prompts'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('the public and authentication pages render', function () {
    $this->get(route('home'))->assertOk()->assertSee('Cognitia');
    $this->get(route('learn.index'))->assertOk()->assertSee('Learning Hub');
    $this->get(route('help'))->assertOk()->assertSee('Does Cognitia book appointments?');
    $this->get(route('login'))->assertOk();
    $this->get(route('register'))->assertOk();
    $this->get(route('password.request'))->assertOk();
});
