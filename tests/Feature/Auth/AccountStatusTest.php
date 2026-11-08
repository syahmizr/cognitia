<?php

use App\Livewire\Admin\UserIndex;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;

test('registration never creates an administrator', function () {
    $this->post(route('register.store'), [
        'name' => 'Someone',
        'email' => 'someone@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'is_admin' => true,
    ]);

    expect(User::where('email', 'someone@example.com')->sole()->isAdmin())->toBeFalse();
});

test('a new account has no role until it creates a child or accepts an invitation', function () {
    $this->post(route('register.store'), [
        'name' => 'Someone',
        'email' => 'someone@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    expect(User::sole()->roleLabel())->toBe('Not linked');
});

test('the make-admin command creates an administrator', function () {
    $this->artisan('cognitia:make-admin', ['email' => 'admin@example.com', '--name' => 'Admin'])
        ->expectsQuestion('Password for the new administrator', 'a-strong-password')
        ->assertSuccessful();

    expect(User::where('email', 'admin@example.com')->sole())
        ->isAdmin()->toBeTrue()
        ->hasVerifiedEmail()->toBeTrue();
});

test('the make-admin command refuses an account linked to a child', function () {
    [$parent] = parentWithChild();

    $this->artisan('cognitia:make-admin', ['email' => $parent->email])->assertFailed();

    expect($parent->refresh()->isAdmin())->toBeFalse();
});

test('an administrator can suspend an account, which cannot then log in', function () {
    $user = User::factory()->create();

    Livewire::actingAs(User::factory()->admin()->create())->test(UserIndex::class)
        ->call('toggleSuspension', $user->id)
        ->assertHasNoErrors();

    expect($user->refresh()->isSuspended())->toBeTrue();

    Auth::logout();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('a suspended user with an open session is signed out on the next request', function () {
    $user = User::factory()->create(['suspended_at' => now()]);

    $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('login'));

    $this->assertGuest();
});

test('an administrator cannot suspend their own account', function () {
    $admin = User::factory()->admin()->create();

    Livewire::actingAs($admin)->test(UserIndex::class)
        ->call('toggleSuspension', $admin->id)
        ->assertHasErrors('account');

    expect($admin->refresh()->isSuspended())->toBeFalse();
});

test('a reactivated account can log in again', function () {
    $user = User::factory()->create(['suspended_at' => now()]);

    Livewire::actingAs(User::factory()->admin()->create())->test(UserIndex::class)
        ->call('toggleSuspension', $user->id);

    Auth::logout();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasNoErrors();

    $this->assertAuthenticatedAs($user);
});
