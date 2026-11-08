<?php

use App\Enums\ChildMemberRole;
use App\Enums\InvitationStatus;
use App\Enums\MembershipStatus;
use App\Livewire\Child\ManageMembers;
use App\Livewire\Dashboard;
use App\Livewire\Invitations\ReviewInvitation;
use App\Models\ChildInvitation;
use App\Models\User;
use App\Notifications\ObserverInvitationNotification;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

test('the parent can invite an observer and only the token hash is stored', function () {
    Notification::fake();
    [$parent] = parentWithChild();

    Livewire::actingAs($parent)->test(ManageMembers::class)
        ->set('email', 'Teacher@Example.com')
        ->set('role', ChildMemberRole::Educator->value)
        ->call('invite')
        ->assertHasNoErrors();

    $invitation = ChildInvitation::sole();
    $plainToken = null;

    Notification::assertSentTo(new AnonymousNotifiable, ObserverInvitationNotification::class, function (ObserverInvitationNotification $notification) use (&$plainToken) {
        $plainToken = $notification->token;

        return true;
    });

    expect($invitation->email)->toBe('teacher@example.com')
        ->and($invitation->status)->toBe(InvitationStatus::Pending)
        ->and($invitation->token_hash)->toBe(ChildInvitation::hashToken($plainToken))
        ->and($invitation->token_hash)->not->toBe($plainToken);
});

test('a second pending invitation to the same email is rejected', function () {
    Notification::fake();
    [$parent, $child] = parentWithChild();
    ChildInvitation::factory()->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']);

    Livewire::actingAs($parent)->test(ManageMembers::class)
        ->set('email', 'teacher@example.com')
        ->set('role', ChildMemberRole::Educator->value)
        ->call('invite')
        ->assertHasErrors('email');
});

test('an observer cannot manage access to the child', function () {
    [, $child] = parentWithChild();

    $this->actingAs(observerOf($child))->get(route('child.members'))->assertForbidden();
});

test('the invited user can accept with the emailed link', function () {
    [, $child] = parentWithChild();
    $invitee = User::factory()->create(['email' => 'teacher@example.com']);
    ChildInvitation::factory()->withToken('secret-token')->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']);

    Livewire::actingAs($invitee)->test(ReviewInvitation::class, ['token' => 'secret-token'])
        ->set('acknowledged', true)
        ->call('accept')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard'));

    expect($invitee->refresh()->isMemberOf($child))->toBeTrue()
        ->and($invitee->activeMembership->role)->toBe(ChildMemberRole::Educator)
        ->and(ChildInvitation::sole()->status)->toBe(InvitationStatus::Accepted);
});

test('an invitation cannot be accepted', function (Closure $makeInvitee, Closure $makeInvitation) {
    [, $child] = parentWithChild();
    $invitee = $makeInvitee($child);
    $makeInvitation(ChildInvitation::factory()->withToken('secret-token'), $child);

    Livewire::actingAs($invitee)->test(ReviewInvitation::class, ['token' => 'secret-token'])
        ->set('acknowledged', true)
        ->call('accept')
        ->assertHasErrors('invitation');

    expect($invitee->refresh()->isMemberOf($child))->toBeFalse();
})->with([
    'by a different email address' => [
        fn () => User::factory()->create(['email' => 'someone-else@example.com']),
        fn ($factory, $child) => $factory->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']),
    ],
    'after it expired' => [
        fn () => User::factory()->create(['email' => 'teacher@example.com']),
        fn ($factory, $child) => $factory->expired()->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']),
    ],
    'after the parent revoked it' => [
        fn () => User::factory()->create(['email' => 'teacher@example.com']),
        fn ($factory, $child) => $factory->revoked()->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']),
    ],
    'by an account already linked to another child' => [
        function () {
            [, $otherChild] = parentWithChild();
            $user = observerOf($otherChild);
            $user->update(['email' => 'teacher@example.com']);

            return $user;
        },
        fn ($factory, $child) => $factory->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']),
    ],
    'by an administrator' => [
        fn () => User::factory()->admin()->create(['email' => 'teacher@example.com']),
        fn ($factory, $child) => $factory->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']),
    ],
]);

test('an invitation cannot be accepted twice', function () {
    [, $child] = parentWithChild();
    $invitee = User::factory()->create(['email' => 'teacher@example.com']);
    ChildInvitation::factory()->withToken('secret-token')->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com', 'status' => InvitationStatus::Accepted]);

    Livewire::actingAs($invitee)->test(ReviewInvitation::class, ['token' => 'secret-token'])
        ->set('acknowledged', true)
        ->call('accept')
        ->assertHasErrors('invitation');
});

test('an unverified user is sent to email verification before reviewing an invitation', function () {
    $this->actingAs(User::factory()->unverified()->create())
        ->get(route('invitations.show', 'secret-token'))
        ->assertRedirect(route('verification.notice'));
});

test('an invitation addressed to the user can be accepted from the dashboard', function () {
    [, $child] = parentWithChild();
    $invitee = User::factory()->create(['email' => 'teacher@example.com']);
    $invitation = ChildInvitation::factory()->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']);

    Livewire::actingAs($invitee)->test(Dashboard::class)
        ->set('acknowledged', true)
        ->call('acceptInvitation', $invitation->id)
        ->assertHasNoErrors();

    expect($invitee->refresh()->isMemberOf($child))->toBeTrue();
});

test('a user cannot accept an invitation addressed to someone else from the dashboard', function () {
    [, $child] = parentWithChild();
    $invitation = ChildInvitation::factory()->create(['child_profile_id' => $child->id, 'email' => 'teacher@example.com']);

    Livewire::actingAs(User::factory()->create())->test(Dashboard::class)
        ->set('acknowledged', true)
        ->call('acceptInvitation', $invitation->id)
        ->assertNotFound();
});

test('the parent can revoke an observer, who then loses access immediately', function () {
    [$parent, $child] = parentWithChild();
    $observer = observerOf($child);

    Livewire::actingAs($parent)->test(ManageMembers::class)
        ->call('revokeMember', $observer->activeMembership->id)
        ->assertHasNoErrors();

    expect($observer->memberships()->sole()->status)->toBe(MembershipStatus::Revoked);

    $this->actingAs($observer->refresh())->get(route('observations.index'))->assertForbidden();
});

test('the parent cannot revoke a member of another child', function () {
    [$parent] = parentWithChild();
    [, $otherChild] = parentWithChild();
    $otherObserver = observerOf($otherChild);

    Livewire::actingAs($parent)->test(ManageMembers::class)
        ->call('revokeMember', $otherObserver->activeMembership->id)
        ->assertNotFound();

    expect($otherObserver->refresh()->isMemberOf($otherChild))->toBeTrue();
});

test('an observer can leave the child', function () {
    [, $child] = parentWithChild();
    $observer = observerOf($child);

    Livewire::actingAs($observer)->test(Dashboard::class)->call('leaveChild');

    expect($observer->refresh()->canJoinChild())->toBeTrue();
});
