<?php

use App\Enums\AppointmentStatus;
use App\Enums\AppointmentType;
use App\Livewire\Appointments\AppointmentIndex;
use App\Livewire\Dashboard;
use App\Models\Appointment;
use App\Notifications\AppointmentReminderNotification;
use App\Services\Screening\FollowupTracker;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

test('the parent records an appointment linked to a screening', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3]);

    Livewire::actingAs($parent)->test(AppointmentIndex::class)
        ->call('create', AppointmentType::FollowupInterview->value, $assessment->id)
        ->set('scheduled_at', now()->addDays(5)->format('Y-m-d\TH:i'))
        ->set('provider', 'Dr. Aminah')
        ->call('save')
        ->assertHasNoErrors();

    expect(Appointment::sole())
        ->child_profile_id->toBe($child->id)
        ->assessment_id->toBe($assessment->id)
        ->status->toBe(AppointmentStatus::Scheduled);
});

test('an appointment needs a type and a date', function () {
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(AppointmentIndex::class)
        ->call('create')
        ->set('scheduled_at', '')
        ->call('save')
        ->assertHasErrors(['type', 'scheduled_at']);
});

test('an appointment cannot be linked to another child\'s screening', function () {
    [$parent] = parentWithChild(22);
    [$otherParent, $otherChild] = parentWithChild(22);
    activeKnowledgeBase();
    $otherAssessment = completedScreening($otherParent, $otherChild, []);

    Livewire::actingAs($parent)->test(AppointmentIndex::class)
        ->call('create', AppointmentType::DevelopmentalCheck->value, $otherAssessment->id)
        ->call('save')
        ->assertHasErrors('assessment_id');

    expect(Appointment::count())->toBe(0);
});

test('a parent cannot change another child\'s appointment', function () {
    [$parent] = parentWithChild();
    [, $otherChild] = parentWithChild();
    $appointment = Appointment::factory()->create(['child_profile_id' => $otherChild->id]);

    Livewire::actingAs($parent)->test(AppointmentIndex::class)
        ->call('setStatus', $appointment->id, 'cancelled')
        ->assertNotFound();

    expect($appointment->refresh()->status)->toBe(AppointmentStatus::Scheduled);
});

test('observers cannot open appointments', function () {
    [, $child] = parentWithChild();

    $this->actingAs(observerOf($child))->get(route('appointments.index'))->assertForbidden();
});

test('a past appointment still marked scheduled can be marked as attended', function () {
    [$parent, $child] = parentWithChild();
    $appointment = Appointment::factory()->inDays(-2)->create(['child_profile_id' => $child->id]);

    expect($appointment->needsStatusUpdate())->toBeTrue();

    Livewire::actingAs($parent)->test(AppointmentIndex::class)
        ->assertSee('Please update these appointments')
        ->call('setStatus', $appointment->id, 'attended');

    expect($appointment->refresh()->status)->toBe(AppointmentStatus::Attended);
});

test('preparation guidance is shown for an appointment', function () {
    [$parent, $child] = parentWithChild();
    $appointment = Appointment::factory()->create(['child_profile_id' => $child->id, 'type' => AppointmentType::DiagnosticEvaluation]);

    Livewire::actingAs($parent)->test(AppointmentIndex::class)
        ->call('toggleGuide', $appointment->id)
        ->assertSee('How to prepare for this appointment')
        ->assertSee(AppointmentType::DiagnosticEvaluation->preparation()[0]);
});

test('the follow-up status tracks the appointment for a medium-risk screening', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3]);
    $tracker = app(FollowupTracker::class);

    expect($tracker->statusFor($assessment)['label'])->toBe('Follow-Up interview not yet booked');

    $appointment = Appointment::factory()->create(['child_profile_id' => $child->id, 'assessment_id' => $assessment->id]);
    expect($tracker->statusFor($assessment)['label'])->toBe('Follow-Up interview scheduled');

    $appointment->update(['status' => AppointmentStatus::Attended]);
    expect($tracker->statusFor($assessment)['label'])->toBe('Follow-Up interview attended');
});

test('a high-risk screening tracks the diagnostic evaluation and a low-risk one needs no follow-up', function () {
    [$parent, $child] = parentWithChild(25);
    activeKnowledgeBase();
    $tracker = app(FollowupTracker::class);

    expect($tracker->statusFor(completedScreening($parent, $child, [1, 2, 3, 4, 5, 6, 7, 8]))['label'])->toBe('Diagnostic evaluation not yet booked')
        ->and($tracker->statusFor(completedScreening($parent, $child, [1]))['label'])->toBe('No follow-up required');
});

test('the reminder command emails the parent once about appointments in the next two days', function () {
    Notification::fake();
    [$parent, $child] = parentWithChild();
    $soon = Appointment::factory()->create(['child_profile_id' => $child->id, 'scheduled_at' => now()->addDay()]);
    Appointment::factory()->create(['child_profile_id' => $child->id, 'scheduled_at' => now()->addDays(10)]);
    Appointment::factory()->create(['child_profile_id' => $child->id, 'scheduled_at' => now()->addDay(), 'status' => AppointmentStatus::Cancelled]);

    $this->artisan('cognitia:send-appointment-reminders')->assertSuccessful();
    $this->artisan('cognitia:send-appointment-reminders')->assertSuccessful();

    Notification::assertSentToTimes($parent, AppointmentReminderNotification::class, 1);
    Notification::assertSentTo($parent, AppointmentReminderNotification::class, fn ($notification) => $notification->appointment->is($soon));
    expect($soon->refresh()->reminder_sent_at)->not->toBeNull();
});

test('the reminder is scheduled daily', function () {
    $this->artisan('schedule:list')->expectsOutputToContain('cognitia:send-appointment-reminders')->assertSuccessful();
});

test('the dashboard reminds the parent about upcoming and overdue appointments', function () {
    [$parent, $child] = parentWithChild();
    Appointment::factory()->create(['child_profile_id' => $child->id, 'scheduled_at' => now()->addDays(3), 'type' => AppointmentType::DevelopmentalCheck]);
    Appointment::factory()->inDays(-1)->create(['child_profile_id' => $child->id]);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('Developmental check / child health visit')
        ->assertSee('past appointment still needs its status updated');
});

test('the dashboard warns when the M-CHAT-R window is closing and the child has not been screened', function () {
    [$parent] = parentWithChild(29);
    activeKnowledgeBase();

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('can only be used until');
});

test('the result page explains the result and shows referral guidance and follow-up status', function () {
    [$parent, $child] = parentWithChild(25);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3, 4, 5, 6, 7, 8]);

    $this->actingAs($parent)->get(route('assessments.show', $assessment))
        ->assertOk()
        ->assertSee('What this result means')
        ->assertSee('This is not a diagnosis')
        ->assertSee('Where to go for a professional evaluation')
        ->assertSee('Diagnostic evaluation not yet booked');
});
