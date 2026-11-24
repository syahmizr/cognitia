<?php

use App\Livewire\Dashboard;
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

test('the parent dashboard journey shows the latest result and where its follow-up stands', function () {
    [$parent, $child] = parentWithChild(25);
    activeKnowledgeBase();
    completedScreening($parent, $child, [1, 2, 3, 4, 5, 6, 7, 8]);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee($child->display_name.'&#039;s screening journey', false)
        ->assertSee('High risk')
        ->assertSee('Diagnostic evaluation not yet booked');
});

test('an unfinished screening is the parent dashboard next step and is not repeated as a notice', function () {
    [$parent, $child] = parentWithChild(22);
    activeKnowledgeBase();
    draftScreening($parent, $child, [], 3);

    Livewire::actingAs($parent)->test(Dashboard::class)
        ->assertSee('Continue screening')
        ->assertSee(route('screening.show', $child->assessments()->first()), false)
        ->assertDontSee('You have an unfinished screening');
});
