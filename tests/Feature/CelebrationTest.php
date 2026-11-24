<?php

use App\Enums\ChildMemberRole;
use App\Enums\ObservationEnvironment;
use App\Livewire\Child\ManageMembers;
use App\Livewire\Observations\CreateObservation;
use App\Livewire\Screening\ScreeningQuestionnaire;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

test('sending an invitation is celebrated straight away', function () {
    Notification::fake();
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(ManageMembers::class)
        ->set('email', 'teacher@example.com')
        ->set('role', ChildMemberRole::Educator->value)
        ->call('invite')
        ->assertHasNoErrors()
        ->assertDispatched('celebrate');
});

test('saving an observation is celebrated on the page it opens next', function () {
    [, $child] = parentWithChild();
    $caregiver = observerOf($child, ChildMemberRole::Caregiver);

    Livewire::actingAs($caregiver)->test(CreateObservation::class)
        ->set('observed_on', now()->subDay()->toDateString())
        ->set('environment', ObservationEnvironment::Home->value)
        ->set('content', 'He lined up the cars by colour.')
        ->call('save')
        ->assertHasNoErrors();

    expect(session('celebrate'))->toContain($child->display_name);

    $this->actingAs($caregiver)->get(route('dashboard'))->assertSee('Your note is now part of', false);
});

test('submitting a screening is never celebrated', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $draft = draftScreening($parent, $child, [1, 2, 3, 4]);

    Livewire::actingAs($parent)->test(ScreeningQuestionnaire::class, ['assessment' => $draft])
        ->call('submit')
        ->assertNotDispatched('celebrate');

    expect(session()->has('celebrate'))->toBeFalse();
});
