<?php

use App\Models\SocialAccount;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;

function fakeSocialiteUser(array $attributes = []): SocialiteUser
{
    $user = new SocialiteUser;
    $user->id = $attributes['id'] ?? 'google-123';
    $user->name = $attributes['name'] ?? 'Social User';
    $user->email = $attributes['email'] ?? 'social@example.com';
    $user->nickname = $attributes['nickname'] ?? null;
    // Google asserts ownership of the address with the OIDC `email_verified` claim.
    $user->setRaw(['email_verified' => $attributes['email_verified'] ?? true]);

    return $user;
}

function enableGoogle(): void
{
    config(['services.google.client_id' => 'test-client-id']);
}

test('social callback creates a user with a personal profile and verified email', function () {
    enableGoogle();

    Socialite::shouldReceive('driver->user')->andReturn(fakeSocialiteUser());

    $response = $this->get('/api/v1/auth/google/callback');

    $response->assertRedirect(config('app.frontend_url'));

    $user = User::where('email', 'social@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->email_verified_at)->not->toBeNull()
        ->and($user->password)->toBeNull()
        ->and($user->personalProfile)->not->toBeNull()
        ->and($user->socialAccounts()->where('provider', 'google')->where('provider_id', 'google-123')->exists())->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

test('social callback links an existing user by email', function () {
    enableGoogle();

    $existing = userWithProfile(userAttributes: ['email' => 'existing@example.com']);

    Socialite::shouldReceive('driver->user')
        ->andReturn(fakeSocialiteUser(['email' => 'existing@example.com', 'id' => 'google-999']));

    $this->get('/api/v1/auth/google/callback')->assertRedirect(config('app.frontend_url'));

    expect(User::count())->toBe(1)
        ->and(SocialAccount::where('user_id', $existing->id)->where('provider_id', 'google-999')->exists())->toBeTrue();

    $this->assertAuthenticatedAs($existing);
});

test('social callback logs in an already-linked account without duplicating it', function () {
    enableGoogle();

    $existing = userWithProfile(userAttributes: ['email' => 'linked@example.com']);
    $existing->socialAccounts()->create(['provider' => 'google', 'provider_id' => 'google-777']);

    Socialite::shouldReceive('driver->user')
        ->andReturn(fakeSocialiteUser(['email' => 'linked@example.com', 'id' => 'google-777']));

    $this->get('/api/v1/auth/google/callback')->assertRedirect(config('app.frontend_url'));

    expect(User::count())->toBe(1)
        ->and(SocialAccount::count())->toBe(1);

    $this->assertAuthenticatedAs($existing);
});

test('a provider without configured credentials returns 404', function () {
    config(['services.google.client_id' => null]);

    $this->get('/api/v1/auth/google/redirect')->assertNotFound();
    $this->get('/api/v1/auth/google/callback')->assertNotFound();
});

test('an unknown provider returns 404', function () {
    $this->get('/api/v1/auth/github/redirect')->assertNotFound();
});

// CB-2: pre-registration takeover. An attacker registers the victim's address
// with a password (unverified); the victim later signs in with Google. The
// accounts must NOT be linked, or the attacker's password opens the victim's
// Google-authenticated account.
test('social callback does not link to an unverified account registered with the same email', function () {
    enableGoogle();

    $squatter = userWithProfile(userAttributes: ['email' => 'victim@example.com', 'email_verified_at' => null]);

    Socialite::shouldReceive('driver->user')
        ->andReturn(fakeSocialiteUser(['email' => 'victim@example.com', 'id' => 'google-victim']));

    $this->get('/api/v1/auth/google/callback')
        ->assertRedirect(rtrim(config('app.frontend_url'), '/').'/login?social_error=account_exists');

    expect(SocialAccount::count())->toBe(0)
        ->and($squatter->fresh()->email_verified_at)->toBeNull();

    $this->assertGuest();
});

test('social callback does not link when the provider has not verified the email', function () {
    enableGoogle();

    userWithProfile(userAttributes: ['email' => 'owner@example.com']);

    Socialite::shouldReceive('driver->user')
        ->andReturn(fakeSocialiteUser(['email' => 'owner@example.com', 'id' => 'google-x', 'email_verified' => false]));

    $this->get('/api/v1/auth/google/callback')
        ->assertRedirect(rtrim(config('app.frontend_url'), '/').'/login?social_error=account_exists');

    expect(SocialAccount::count())->toBe(0);
    $this->assertGuest();
});

test('a new social user is only marked verified when the provider verified the email', function () {
    enableGoogle();

    Socialite::shouldReceive('driver->user')
        ->andReturn(fakeSocialiteUser(['email' => 'fresh@example.com', 'email_verified' => false]));

    $this->get('/api/v1/auth/google/callback')->assertRedirect(config('app.frontend_url'));

    expect(User::where('email', 'fresh@example.com')->first()->email_verified_at)->toBeNull();
});
