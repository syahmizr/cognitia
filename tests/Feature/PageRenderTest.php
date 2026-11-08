<?php

use App\Livewire\Screening\ScreeningQuestionnaire;
use App\Models\Assessment;
use App\Models\ChildInvitation;
use App\Models\ObservationReport;
use App\Models\User;
use Livewire\Livewire;

test('every parent page renders', function () {
    [$parent, $child] = parentWithChild(22);
    [$instrument] = activeKnowledgeBase();
    $observer = observerOf($child);
    ChildInvitation::factory()->create(['child_profile_id' => $child->id]);
    $report = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $observer->id]);
    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class)
        ->set('answers', answersWithRiskItems($instrument, [1, 2, 3, 4, 5, 6, 7, 8]))
        ->call('submit');

    $this->actingAs($parent);

    foreach ([
        route('dashboard'),
        route('child.edit'),
        route('child.members'),
        route('observations.index'),
        route('observations.create'),
        route('observations.show', $report),
        route('screening.create'),
        route('assessments.index'),
        route('assessments.show', Assessment::sole()),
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

    $this->actingAs(User::factory()->admin()->create());

    foreach ([
        route('admin.dashboard'),
        route('admin.instruments.index'),
        route('admin.instruments.show', $instrument),
        route('admin.rule-sets.index'),
        route('admin.rule-sets.show', $ruleSet),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('the public pages render', function () {
    $this->get(route('home'))->assertOk()->assertSee('Cognitia');
    $this->get(route('about-screening'))->assertOk();
});
