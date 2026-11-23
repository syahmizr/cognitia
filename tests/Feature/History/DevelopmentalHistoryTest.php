<?php

use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Livewire\History\DevelopmentalHistory;
use App\Models\Appointment;
use App\Models\ObservationReport;
use App\Services\History\DevelopmentalTimeline;
use Livewire\Livewire;

test('the timeline lists every kind of record in date order with its source', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $educator = observerOf($child);
    completedScreening($parent, $child, [1]);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $educator->id, 'observer_name' => 'Cikgu Farah', 'observed_on' => now()->subDays(20)]);
    Appointment::factory()->create(['child_profile_id' => $child->id, 'scheduled_at' => now()->addDays(5)]);

    $entries = app(DevelopmentalTimeline::class)->for($child);

    expect($entries->pluck('kind')->unique()->sort()->values()->all())->toBe(['appointment', 'observation', 'profile', 'screening'])
        ->and($entries->first()['kind'])->toBe('appointment')
        ->and($entries->firstWhere('kind', 'observation')['source'])->toContain('Cikgu Farah')
        ->and($entries->firstWhere('kind', 'screening')['source'])->toBe('Official M-CHAT-R, parent report');

    $timestamps = $entries->map(fn ($entry) => $entry['date']->getTimestamp())->all();
    $sorted = $timestamps;
    rsort($sorted);
    expect($timestamps)->toBe($sorted);
});

test('the timeline can be filtered by kind and by observer role', function () {
    [$parent, $child] = parentWithChild(22);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_role' => ChildMemberRole::Educator, 'observer_name' => 'Educator Person']);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_role' => ChildMemberRole::Caregiver, 'observer_name' => 'Caregiver Person']);

    Livewire::actingAs($parent)->test(DevelopmentalHistory::class)
        ->set('kinds', ['observation'])
        ->set('observer', ChildMemberRole::Educator->value)
        ->assertSee('Educator Person')
        ->assertDontSee('Caregiver Person')
        ->assertDontSee('Child profile created');
});

test('the timeline can be filtered by environment and date', function () {
    [$parent, $child] = parentWithChild(22);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'environment' => ObservationEnvironment::Home, 'observer_name' => 'Recent Home Observer', 'observed_on' => now()->subDays(5)]);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'environment' => ObservationEnvironment::ChildcareSchool, 'observer_name' => 'School Observer', 'observed_on' => now()->subDays(5)]);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'environment' => ObservationEnvironment::Home, 'observer_name' => 'Earlier Home Observer', 'observed_on' => now()->subDays(60)]);

    Livewire::actingAs($parent)->test(DevelopmentalHistory::class)
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('from', now()->subDays(30)->toDateString())
        ->assertSee('Recent Home Observer')
        ->assertDontSee('School Observer')
        ->assertDontSee('Earlier Home Observer')
        ->assertDontSee('Child profile created');
});

test('an invalid timeline date is ignored', function () {
    [$parent, $child] = parentWithChild(22);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_name' => 'Earlier Observer', 'observed_on' => now()->subDays(60)]);

    Livewire::actingAs($parent)->test(DevelopmentalHistory::class)
        ->set('from', '2026-13-45')
        ->assertOk()
        ->assertSee('Earlier Observer');
});

test('only the parent can open the developmental history', function () {
    [, $child] = parentWithChild();

    $this->actingAs(observerOf($child))->get(route('child.history'))->assertForbidden();
});
