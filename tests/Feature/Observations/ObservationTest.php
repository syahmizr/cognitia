<?php

use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Livewire\Observations\CreateObservation;
use App\Livewire\Observations\ObservationIndex;
use App\Models\ObservationReport;
use Livewire\Livewire;

test('an observer submits an independent observation recorded with their role', function () {
    [, $child] = parentWithChild();
    $caregiver = observerOf($child, ChildMemberRole::Caregiver);

    Livewire::actingAs($caregiver)->test(CreateObservation::class)
        ->set('observed_on', now()->subDay()->toDateString())
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('content', 'Adam rarely responds when his name is called at home.')
        ->call('save')
        ->assertHasNoErrors();

    $report = ObservationReport::sole();

    expect($report->child_profile_id)->toBe($child->id)
        ->and($report->observer_user_id)->toBe($caregiver->id)
        ->and($report->observer_role)->toBe(ChildMemberRole::Caregiver);
});

test('an observation cannot be dated in the future', function () {
    [, $child] = parentWithChild();

    Livewire::actingAs(observerOf($child))->test(CreateObservation::class)
        ->set('observed_on', now()->addDay()->toDateString())
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('content', 'A valid observation description.')
        ->call('save')
        ->assertHasErrors('observed_on');
});

test('observers see only their own observations while the parent sees all', function () {
    [$parent, $child] = parentWithChild();
    $educator = observerOf($child);
    $caregiver = observerOf($child, ChildMemberRole::Caregiver);
    $educatorReport = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $educator->id]);
    $caregiverReport = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $caregiver->id]);

    Livewire::actingAs($educator)->test(ObservationIndex::class)
        ->assertSee($educatorReport->content)
        ->assertDontSee($caregiverReport->content);

    Livewire::actingAs($parent)->test(ObservationIndex::class)
        ->assertSee($educatorReport->content)
        ->assertSee($caregiverReport->content);
});

test('an observer cannot open another observer\'s report', function () {
    [, $child] = parentWithChild();
    $caregiverReport = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => observerOf($child, ChildMemberRole::Caregiver)->id]);

    $this->actingAs(observerOf($child))->get(route('observations.show', $caregiverReport))->assertForbidden();
});

test('a member of another child cannot open a report by changing its id', function () {
    [, $child] = parentWithChild();
    [$otherParent] = parentWithChild();
    $report = ObservationReport::factory()->create(['child_profile_id' => $child->id]);

    $this->actingAs($otherParent)->get(route('observations.show', $report))->assertForbidden();
});

test('a revoked observer can no longer open their own report', function () {
    [, $child] = parentWithChild();
    $observer = observerOf($child);
    $report = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $observer->id]);
    $observer->activeMembership->update(['status' => 'revoked']);

    $this->actingAs($observer->refresh())->get(route('observations.show', $report))->assertForbidden();
});

test('a submitted observation cannot be modified', function () {
    ObservationReport::factory()->create()->update(['content' => 'changed']);
})->throws(LogicException::class);

test('an amendment is stored as a new report linked to the original', function () {
    [, $child] = parentWithChild();
    $observer = observerOf($child);
    $original = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => $observer->id, 'content' => 'Original observation text.']);

    $this->actingAs($observer);

    Livewire::withQueryParams(['amend' => $original->id])->test(CreateObservation::class)
        ->set('content', 'Corrected observation text.')
        ->call('save')
        ->assertHasNoErrors();

    expect(ObservationReport::count())->toBe(2)
        ->and($original->refresh()->content)->toBe('Original observation text.')
        ->and($original->amendments()->sole()->content)->toBe('Corrected observation text.');
});

test('an observer cannot amend someone else\'s observation', function () {
    [, $child] = parentWithChild();
    $original = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'observer_user_id' => observerOf($child)->id]);

    $this->actingAs(observerOf($child, ChildMemberRole::Caregiver))
        ->get(route('observations.create', ['amend' => $original->id]))
        ->assertForbidden();
});
