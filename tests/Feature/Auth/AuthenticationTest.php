<?php

use App\Models\User;
use Livewire\Volt\Volt as LivewireVolt;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('login screen includes password manager attributes', function () {
    $html = $this->get('/login')->assertOk()->getContent();

    expect($html)
        ->toContain('autocomplete="username"')
        ->toContain('autocomplete="current-password"')
        ->toContain('name="email"')
        ->toContain('name="password"')
        ->toContain('id="email"')
        ->toContain('id="password"');
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = LivewireVolt::test('auth.login')
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('users can authenticate with a differently cased email', function () {
    $user = User::factory()->create([
        'email' => 'Person.User@Example.com',
    ]);

    $response = LivewireVolt::test('auth.login')
        ->set('email', '  PERSON.user@example.com  ')
        ->set('password', 'password')
        ->call('login');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $response = LivewireVolt::test('auth.login')
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('login');

    $response->assertHasErrors('email');

    $this->assertGuest();
});

test('inactive users with a correct password see an inactive account message', function () {
    $user = User::factory()->create();
    $user->delete();

    $response = LivewireVolt::test('auth.login')
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login');

    $response->assertHasErrors(['email' => __('auth.inactive')]);

    $this->assertGuest();
});

test('inactive users with an incorrect password see invalid credentials', function () {
    $user = User::factory()->create();
    $user->delete();

    $response = LivewireVolt::test('auth.login')
        ->set('email', $user->email)
        ->set('password', 'wrong-password')
        ->call('login');

    $response->assertHasErrors(['email' => __('auth.failed')]);

    $this->assertGuest();
});

test('unverified users with a correct password can authenticate', function () {
    $user = User::factory()->unverified()->create();

    $response = LivewireVolt::test('auth.login')
        ->set('email', $user->email)
        ->set('password', 'password')
        ->call('login');

    $response
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $response->assertRedirect('/');

    $this->assertGuest();
});
