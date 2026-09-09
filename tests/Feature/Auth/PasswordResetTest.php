<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Volt\Volt;

test('reset password link screen can be rendered', function () {
    $response = $this->get('/forgot-password');

    $response->assertStatus(200);
});

test('forgot password screen includes password manager attributes', function () {
    $html = $this->get('/forgot-password')->assertOk()->getContent();

    expect($html)
        ->toContain('autocomplete="username"')
        ->toContain('name="email"')
        ->toContain('id="email"');
});

test('reset password link can be requested', function () {
    Notification::fake();

    $user = User::factory()->create();

    Volt::test('auth.forgot-password')
        ->set('email', $user->email)
        ->call('sendPasswordResetLink');

    Notification::assertSentTo($user, ResetPassword::class);
});

test('reset password link can be requested with a differently cased email', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'Person.User@Example.com',
    ]);

    Volt::test('auth.forgot-password')
        ->set('email', '  PERSON.user@example.com  ')
        ->call('sendPasswordResetLink');

    Notification::assertSentTo($user, ResetPassword::class);
});

test('reset password screen can be rendered', function () {
    Notification::fake();

    $user = User::factory()->create();

    Volt::test('auth.forgot-password')
        ->set('email', $user->email)
        ->call('sendPasswordResetLink');

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
        $response = $this->get('/reset-password/'.$notification->token);

        $response->assertStatus(200);

        return true;
    });
});

test('reset password screen includes password manager attributes', function () {
    $html = $this->get('/reset-password/test-token')->assertOk()->getContent();

    expect($html)
        ->toContain('autocomplete="username"')
        ->toContain('autocomplete="new-password"')
        ->toContain('name="email"')
        ->toContain('name="password"')
        ->toContain('id="email"')
        ->toContain('id="password"');
});

test('password can be reset with valid token', function () {
    Notification::fake();

    $user = User::factory()->create();

    Volt::test('auth.forgot-password')
        ->set('email', $user->email)
        ->call('sendPasswordResetLink');

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $response = Volt::test('auth.reset-password', ['token' => $notification->token])
            ->set('email', $user->email)
            ->set('password', 'new-password')
            ->set('password_confirmation', 'new-password')
            ->call('resetPassword');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);
        expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();

        return true;
    });
});

test('password reset authenticates and does not redirect to login', function () {
    Notification::fake();

    $user = User::factory()->create();

    Volt::test('auth.forgot-password')
        ->set('email', $user->email)
        ->call('sendPasswordResetLink');

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $response = Volt::test('auth.reset-password', ['token' => $notification->token])
            ->set('email', $user->email)
            ->set('password', 'new-password')
            ->set('password_confirmation', 'new-password')
            ->call('resetPassword');

        $response->assertRedirect(route('dashboard', absolute: false));
        expect($response->effects['redirect'] ?? '')->not->toContain('/login');

        return true;
    });
});

test('password reset with mixed-case email authenticates the user', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'Person.User@Example.com',
    ]);

    Volt::test('auth.forgot-password')
        ->set('email', 'person.user@example.com')
        ->call('sendPasswordResetLink');

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $response = Volt::test('auth.reset-password', ['token' => $notification->token])
            ->set('email', 'PERSON.user@example.com')
            ->set('password', 'new-password')
            ->set('password_confirmation', 'new-password')
            ->call('resetPassword');

        $response
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($user);

        return true;
    });
});

test('password reset marks an unverified email as verified', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create();

    Volt::test('auth.forgot-password')
        ->set('email', $user->email)
        ->call('sendPasswordResetLink');

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        Volt::test('auth.reset-password', ['token' => $notification->token])
            ->set('email', $user->email)
            ->set('password', 'new-password')
            ->set('password_confirmation', 'new-password')
            ->call('resetPassword')
            ->assertHasNoErrors();

        expect($user->fresh()->email_verified_at)->not->toBeNull();

        return true;
    });
});
