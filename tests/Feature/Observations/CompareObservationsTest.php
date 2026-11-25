<?php

use App\Enums\ObservationEnvironment;
use App\Livewire\Observations\CompareObservations;
use App\Models\Assessment;
use App\Models\ObservationPrompt;
use App\Models\ObservationReport;
use App\Services\Observations\ObservationComparison;
use Livewire\Livewire;

/**
 * Create an observation with one structured response.
 */
function observationIn(int $childId, ObservationEnvironment $environment, string $area, string $text, string $observer, int $daysAgo = 5): ObservationReport
{
    $report = ObservationReport::factory()->create([
        'child_profile_id' => $childId,
        'environment' => $environment,
        'observer_name' => $observer,
        'observed_on' => now()->subDays($daysAgo),
        'content' => null,
    ]);
    $report->responses()->create(['area_snapshot' => $area, 'prompt_snapshot' => 'Prompt', 'response' => $text]);

    return $report;
}

test('areas noted in several environments are marked as similar and others as different', function () {
    [, $child] = parentWithChild();
    ObservationPrompt::factory()->create(['area' => 'Communication', 'sort_order' => 1]);
    ObservationPrompt::factory()->create(['area' => 'Play', 'sort_order' => 2]);
    observationIn($child->id, ObservationEnvironment::Home, 'Communication', 'Rarely responds to name at home', 'Parent A');
    observationIn($child->id, ObservationEnvironment::ChildcareSchool, 'Communication', 'Rarely responds to name at taska', 'Educator B');
    observationIn($child->id, ObservationEnvironment::ChildcareSchool, 'Play', 'Lines up blocks', 'Educator B');

    $comparison = app(ObservationComparison::class)->for($child);
    $areas = collect($comparison['areas'])->keyBy('area');

    expect($areas['Communication']['pattern'])->toBe('similar')
        ->and($areas['Communication']['environments'])->toBe(['home', 'childcare_school'])
        ->and($areas['Play']['pattern'])->toBe('different')
        ->and($comparison['reportCounts']['childcare_school'])->toBe(2)
        ->and(array_column($comparison['areas'], 'area'))->toBe(['Communication', 'Play']);
});

test('the period filter excludes older observations', function () {
    [$parent, $child] = parentWithChild();
    observationIn($child->id, ObservationEnvironment::Home, 'Play', 'Recent play note', 'Parent A', 10);
    observationIn($child->id, ObservationEnvironment::Home, 'Play', 'Old play note', 'Parent A', 200);

    Livewire::actingAs($parent)->test(CompareObservations::class)
        ->set('period', '90')
        ->assertSee('Recent play note')
        ->assertDontSee('Old play note')
        ->set('period', 'all')
        ->assertSee('Old play note');
});

test('comparing observations never changes any screening result', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3]);
    observationIn($child->id, ObservationEnvironment::Home, 'Play', 'Some note', 'Parent A');

    Livewire::actingAs($parent)->test(CompareObservations::class)->assertSee('never combined with an M-CHAT-R or AQ-Child result');

    expect(Assessment::sole()->total_score)->toBe($assessment->total_score)
        ->and(Assessment::sole()->updated_at->equalTo($assessment->updated_at))->toBeTrue();
});

test('only the parent can compare observations', function () {
    [, $child] = parentWithChild();

    $this->actingAs(observerOf($child))->get(route('observations.compare'))->assertForbidden();
});
