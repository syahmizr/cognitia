<?php

use App\Livewire\Screening\ScreeningOverview;
use App\Models\ChildProfile;
use App\Models\InstrumentVersion;
use Livewire\Livewire;

test('the eligibility window runs from 16 months to the day before 31 months', function () {
    [$instrument] = activeKnowledgeBase();
    $child = ChildProfile::factory()->create(['date_of_birth' => '2025-01-15']);

    $window = $instrument->eligibilityWindowFor($child);

    expect($window['from']->toDateString())->toBe('2026-05-15')
        ->and($window['until']->toDateString())->toBe('2027-08-14');
});

test('the window agrees with the age check at its boundaries', function () {
    [$instrument] = activeKnowledgeBase();
    $child = ChildProfile::factory()->create(['date_of_birth' => '2025-01-15']);
    $window = $instrument->eligibilityWindowFor($child);

    $this->travelTo($window['from']);
    expect($instrument->acceptsAge($child->ageInMonths()))->toBeTrue();

    $this->travelTo($window['from']->copy()->subDay());
    expect($instrument->acceptsAge($child->ageInMonths()))->toBeFalse();

    $this->travelTo($window['until']);
    expect($instrument->acceptsAge($child->ageInMonths()))->toBeTrue();

    $this->travelTo($window['until']->copy()->addDay());
    expect($instrument->acceptsAge($child->ageInMonths()))->toBeFalse();
});

test('a child who is too young sees the date they become eligible', function () {
    [$parent, $child] = parentWithChild(12);
    activeKnowledgeBase();
    $from = InstrumentVersion::active()->eligibilityWindowFor($child)['from'];

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->assertSee('not old enough')
        ->assertSee($from->format('j M Y'))
        ->assertDontSee('Start screening');
});

test('a child who is too old cannot start and is told the instrument is not appropriate', function () {
    [$parent] = parentWithChild(34);
    activeKnowledgeBase();

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->assertSee('not appropriate at this age')
        ->assertDontSee('Start screening');
});

test('previous screenings are listed and a recent screening is pointed out', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    completedScreening($parent, $child, [1, 2, 3]);

    Livewire::actingAs($parent)->test(ScreeningOverview::class)
        ->assertSee('Previous screenings')
        ->assertSee('Medium risk')
        ->assertSee('was last screened 0 days ago');
});
