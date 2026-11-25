<?php

use App\Livewire\NotificationCentre;
use App\Models\ChildInvitation;
use App\Models\User;
use Livewire\Livewire;

test('a parent sees their next steps in the notification centre', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    draftScreening($parent, $child, [], 3);

    Livewire::actingAs($parent)->test(NotificationCentre::class)
        ->assertSee('You have an unfinished M-CHAT-R screening (3 answered). Your answers are saved.')
        ->assertSee(route('screening.show', $child->assessments()->first()), false);
});

test('an observer is reminded to record their first observation', function () {
    [, $child] = parentWithChild(22);

    Livewire::actingAs(observerOf($child))->test(NotificationCentre::class)
        ->assertSee('Record your first observation of '.$child->display_name.'.');
});

test('an account without a child is told about invitations sent to its email', function () {
    $user = User::factory()->create();
    ChildInvitation::factory()->create(['email' => $user->email]);

    Livewire::actingAs($user)->test(NotificationCentre::class)
        ->assertSee('You have 1 invitation to observe a child.');
});

test('an account without a child or invitations is shown how to get started', function () {
    Livewire::actingAs(User::factory()->create())->test(NotificationCentre::class)
        ->assertSee('Your account is not linked to a child yet.');
});
