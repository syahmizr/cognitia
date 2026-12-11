<?php

use App\Actions\Children\SwitchChild;
use App\Livewire\Reports\PreparationPack;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\ChildProfile;
use App\Models\ObservationReport;
use Livewire\Livewire;

test('the parent previews only the records they chose, with the not-a-diagnosis label', function () {
    activeKnowledgeBase();
    [$parent, $child] = parentWithChild();
    completedScreening($parent, $child, [2, 5]);
    $chosen = ObservationReport::factory()->create(['child_profile_id' => $child->id, 'content' => 'Lines up blocks every morning.']);
    ObservationReport::factory()->create(['child_profile_id' => $child->id, 'content' => 'Not chosen for the pack.']);

    Livewire::actingAs($parent)->test(PreparationPack::class)
        ->set('observationIds', [$chosen->id])
        ->set('questions', "Should we see a speech therapist?\nHow long is the waiting list?")
        ->assertSee('Parent-prepared information for professional discussion. This document is not a diagnostic report.')
        ->assertSee('M-CHAT-R')
        ->assertSee('Lines up blocks every morning.')
        ->assertDontSee('Not chosen for the pack.')
        ->assertSee('How long is the waiting list?');
});

test('records of another child cannot be added by changing the selection', function () {
    [$parent, $child] = parentWithChild();
    $sibling = ChildProfile::factory()->withParent($parent)->create();
    $otherFamily = ObservationReport::factory()->create(['content' => 'Another family\'s note.']);
    $siblingNote = ObservationReport::factory()->create(['child_profile_id' => $sibling->id, 'content' => 'The sibling\'s note.']);
    $siblingVisit = Appointment::factory()->create(['child_profile_id' => $sibling->id, 'provider' => 'Dr Sibling', 'scheduled_at' => now()->subWeek()]);

    app(SwitchChild::class)->handle($parent, $child);

    Livewire::actingAs($parent)->test(PreparationPack::class)
        ->set('observationIds', [$otherFamily->id, $siblingNote->id])
        ->set('appointmentIds', [$siblingVisit->id])
        ->assertDontSee('Another family\'s note.')
        ->assertDontSee('The sibling\'s note.')
        ->assertDontSee('Dr Sibling');
});

test('the parent downloads the pack as a PDF and the download is logged', function () {
    [$parent, $child] = parentWithChild();

    Livewire::actingAs($parent)->test(PreparationPack::class)
        ->set('notes', 'He has started pointing.')
        ->call('download')
        ->assertFileDownloaded();

    expect(AuditLog::query()->where('action', 'preparation_pack.downloaded')->sole()->child_profile_id)->toBe($child->id);
});

test('observers cannot prepare a pack', function () {
    [, $child] = parentWithChild();

    $this->actingAs(observerOf($child))->get(route('child.prepare'))->assertForbidden();
});

test('the questions from the appointment are filled in to start with', function () {
    [$parent, $child] = parentWithChild();
    $appointment = Appointment::factory()->create(['child_profile_id' => $child->id, 'notes' => 'Ask about hearing test']);

    $this->actingAs($parent)->get(route('child.prepare', ['appointment' => $appointment->id]))
        ->assertOk()
        ->assertSee('Ask about hearing test');
});
