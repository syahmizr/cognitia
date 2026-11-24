<?php

use App\Enums\ChildMemberRole;
use App\Livewire\Dashboard;
use App\Models\Appointment;
use App\Models\User;
use Livewire\Livewire;

test('guests are redirected to the login page', function () {
    $response = $this->get(route('dashboard'));
    $response->assertRedirect(route('login'));
});

test('authenticated users can visit the dashboard', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
});

test('an unfinished screening is the parent dashboard next step and is not repeated as a notice', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    draftScreening($parent, $child, [], 3);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('Continue screening')
        ->assertSee('3 of 20 answered')
        ->assertSee(route('screening.show', $child->assessments()->first()), false)
        ->assertDontSee('You have an unfinished screening');
});

test('an earlier result is shown apart from the unfinished screening and never as its result', function () {
    [$parent, $child] = parentWithChild(25);
    activeKnowledgeBase();
    $previous = completedScreening($parent, $child, [1, 2, 3, 4]);
    draftScreening($parent, $child, [], 2);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertViewHas('nextStep', fn (array $step) => $step['kind'] === 'continue'
            && collect($step['steps'])->every(fn (array $item) => $item['state'] !== 'done'))
        ->assertViewHas('previousAssessment', fn ($assessment) => $assessment?->is($previous))
        ->assertSee('Previous screening');
});

test('a result that needs the Follow-Up interview asks the parent to book it until it is booked', function () {
    [$parent, $child] = parentWithChild(25);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3, 4]);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('Book the Follow-Up interview')
        ->assertSee(e(route('appointments.index', ['type' => 'followup_interview', 'assessment' => $assessment->id])), false)
        ->assertDontSee('Record the results once it is done.');

    Appointment::factory()->for($child, 'child')->create(['assessment_id' => $assessment->id]);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('Follow-Up interview on '.now()->addDays(10)->format('j M Y'));
});

test('once the Follow-Up interview date has passed the parent is asked to record the results', function () {
    [$parent, $child] = parentWithChild(25);
    activeKnowledgeBase();
    $assessment = completedScreening($parent, $child, [1, 2, 3, 4]);
    Appointment::factory()->for($child, 'child')->inDays(-2)->create(['assessment_id' => $assessment->id]);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('Record the Follow-Up results')
        ->assertSee(route('assessments.followup', $assessment), false)
        ->assertSee('past appointment still needs its status updated');
});

test('a result that recommends an evaluation asks the parent to arrange one', function () {
    [$parent, $child] = parentWithChild(25);
    activeKnowledgeBase();
    completedScreening($parent, $child, [1, 2, 3, 4, 5, 6, 7, 8]);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('Arrange a professional evaluation')
        ->assertDontSee('No appointment has been recorded since the last screening');
});

test('an eligible child who was never screened is offered the first screening', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('Start '.e($child->display_name).'&#039;s first screening', false)
        ->assertSee(route('screening.create'), false);
});

test('caregivers and educators each get a home page for their own setting', function () {
    [, $child] = parentWithChild();

    $this->actingAs(observerOf($child, ChildMemberRole::Caregiver))
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Everyday moments to watch')
        ->assertDontSee('Moments to watch in class');

    $this->actingAs(observerOf($child, ChildMemberRole::Educator))
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Moments to watch in class')
        ->assertDontSee('Everyday moments to watch');
});
