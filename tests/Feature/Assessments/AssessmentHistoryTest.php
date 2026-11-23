<?php

use App\Livewire\Assessments\AssessmentIndex;
use App\Models\Assessment;
use App\Models\User;
use Illuminate\Support\Collection;
use Livewire\Livewire;

/**
 * A parent with an older low-risk screening and a recent medium-risk screening.
 *
 * @return array{0: User, 1: Assessment, 2: Assessment}
 */
function parentWithTwoScreenings(): array
{
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();

    test()->travelTo(now()->subDays(40));
    $low = completedScreening($parent, $child, []);
    test()->travelBack();

    $medium = completedScreening($parent, $child, [1, 2, 3, 4]);

    return [$parent, $low, $medium];
}

test('screening history can be filtered by risk level', function () {
    [$parent, $low, $medium] = parentWithTwoScreenings();

    Livewire::actingAs($parent)->test(AssessmentIndex::class)
        ->set('risk', 'medium')
        ->assertViewHas('assessments', fn (Collection $assessments) => $assessments->pluck('id')->all() === [$medium->id]);
});

test('screening history can be filtered by date range', function () {
    [$parent, $low, $medium] = parentWithTwoScreenings();

    Livewire::actingAs($parent)->test(AssessmentIndex::class)
        ->set('to', now()->subDays(30)->toDateString())
        ->assertViewHas('assessments', fn (Collection $assessments) => $assessments->pluck('id')->all() === [$low->id])
        ->set('to', '')
        ->set('from', now()->subDays(30)->toDateString())
        ->assertViewHas('assessments', fn (Collection $assessments) => $assessments->pluck('id')->all() === [$medium->id]);
});

test('screening history can be filtered by instrument version', function () {
    [$parent, $low, $medium] = parentWithTwoScreenings();

    Livewire::actingAs($parent)->test(AssessmentIndex::class)
        ->set('instrument', (string) $medium->instrument_version_id)
        ->assertViewHas('assessments', fn (Collection $assessments) => $assessments->count() === 2)
        ->set('instrument', (string) ($medium->instrument_version_id + 1000))
        ->assertViewHas('assessments', fn (Collection $assessments) => $assessments->isEmpty());
});

test('invalid history filters are ignored instead of failing', function () {
    [$parent] = parentWithTwoScreenings();

    Livewire::actingAs($parent)->test(AssessmentIndex::class)
        ->set('risk', 'extreme')
        ->set('from', 'not-a-date')
        ->set('instrument', 'abc')
        ->assertOk()
        ->assertViewHas('isFiltered', false)
        ->assertViewHas('assessments', fn (Collection $assessments) => $assessments->count() === 2);
});
