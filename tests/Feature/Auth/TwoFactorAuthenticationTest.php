<?php

use App\Livewire\Settings\Security;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use PragmaRX\Google2FA\Google2FA;

/**
 * The code an authenticator app would show right now for the user's secret.
 */
function currentTwoFactorCode(User $user): string
{
    return app(Google2FA::class)->getCurrentOtp(decrypt($user->refresh()->two_factor_secret));
}

/**
 * A user who has turned two-factor on and confirmed it.
 */
function userWithTwoFactor(): User
{
    $user = User::factory()->create();

    Livewire::actingAs($user)->test(Security::class)->call('enableTwoFactor');
    Livewire::actingAs($user)->test(Security::class)->set('code', currentTwoFactorCode($user))->call('confirmTwoFactor');

    auth()->logout();

    // Fortify refuses a code that was already used; forget the confirming code, as a later login would.
    Cache::flush();

    return $user->refresh();
}

test('a user turns on two-factor by scanning the QR code and confirming a code', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)->test(Security::class)
        ->assertSee('Turn on two-factor authentication')
        ->call('enableTwoFactor')
        ->assertSee('Scan this QR code')
        ->assertSee('<svg', false);

    expect($user->refresh()->hasEnabledTwoFactorAuthentication())->toBeFalse();

    Livewire::actingAs($user)->test(Security::class)
        ->set('code', currentTwoFactorCode($user))
        ->call('confirmTwoFactor')
        ->assertHasNoErrors()
        ->assertSee('Recovery codes');

    expect($user->refresh()->hasEnabledTwoFactorAuthentication())->toBeTrue()
        ->and($user->recoveryCodes())->toHaveCount(8);
});

test('a wrong code does not turn two-factor on', function () {
    $user = User::factory()->create();
    Livewire::actingAs($user)->test(Security::class)->call('enableTwoFactor');

    Livewire::actingAs($user)->test(Security::class)
        ->set('code', '000000')
        ->call('confirmTwoFactor')
        ->assertHasErrors('code');

    expect($user->refresh()->hasEnabledTwoFactorAuthentication())->toBeFalse();
});

test('logging in with two-factor on asks for a code before the dashboard', function () {
    $user = userWithTwoFactor();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('two-factor.login'));
    $this->assertGuest();

    $this->get(route('two-factor.login'))->assertOk()->assertSee('Authentication code');

    $this->post(route('two-factor.login.store'), ['code' => currentTwoFactorCode($user)])
        ->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticatedAs($user);
});

test('the same code cannot be used twice', function () {
    $user = userWithTwoFactor();
    $code = currentTwoFactorCode($user);

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    $this->post(route('two-factor.login.store'), ['code' => $code]);
    $this->assertAuthenticatedAs($user);
    auth()->logout();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    $this->post(route('two-factor.login.store'), ['code' => $code]);

    $this->assertGuest();
});

test('a wrong code at login is refused', function () {
    $user = userWithTwoFactor();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    $this->post(route('two-factor.login.store'), ['code' => '000000']);

    $this->assertGuest();
});

test('a recovery code logs the user in once and cannot be reused', function () {
    $user = userWithTwoFactor();
    $recoveryCode = $user->recoveryCodes()[0];

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    $this->post(route('two-factor.login.store'), ['recovery_code' => $recoveryCode]);
    $this->assertAuthenticatedAs($user);

    expect($user->refresh()->recoveryCodes())->not->toContain($recoveryCode);
});

test('turning two-factor off returns to password-only login', function () {
    $user = userWithTwoFactor();

    Livewire::actingAs($user)->test(Security::class)->call('disableTwoFactor');
    auth()->logout();

    expect($user->refresh()->two_factor_secret)->toBeNull();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('dashboard', absolute: false));
});

test('a suspended account is still refused before the two-factor step', function () {
    $user = userWithTwoFactor();
    $user->forceFill(['suspended_at' => now()])->save();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});
