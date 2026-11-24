<?php

use App\Models\User;

beforeEach(function () {
    config(['app.interface_locale' => 'ms']);
});

test('a visitor with no preference sees the site in Bahasa Malaysia', function () {
    $this->withHeader('Accept-Language', '')
        ->get(route('help'))
        ->assertOk()
        ->assertSee('<html lang="ms"', false)
        ->assertSee('Pusat bantuan');
});

test('a browser that prefers English gets English', function () {
    $this->withHeader('Accept-Language', 'en-GB,en;q=0.9')
        ->get(route('help'))
        ->assertSee('<html lang="en"', false)
        ->assertSee('Help centre');
});

test('a browser that lists Malay before English gets Malay', function () {
    $this->withHeader('Accept-Language', 'ms-MY,ms;q=0.9,en;q=0.8')
        ->get(route('help'))
        ->assertSee('<html lang="ms"', false);
});

test('choosing a language remembers it in a cookie for visitors', function () {
    $this->from(route('help'))
        ->post(route('locale.update'), ['locale' => 'en'])
        ->assertRedirect(route('help'))
        ->assertCookie('locale', 'en');

    $this->withCookie('locale', 'en')->get(route('help'))->assertSee('<html lang="en"', false);
});

test('a signed-in user\'s choice is saved on the account and wins over the browser', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('locale.update'), ['locale' => 'en'])->assertRedirect();

    expect($user->fresh()->locale)->toBe('en');

    $this->actingAs($user->fresh())
        ->withHeader('Accept-Language', 'ms')
        ->get(route('help'))
        ->assertSee('<html lang="en"', false);
});

test('only the offered languages can be chosen', function () {
    $this->post(route('locale.update'), ['locale' => 'fr'])->assertSessionHasErrors('locale');
    $this->post(route('locale.update'), [])->assertSessionHasErrors('locale');
});
