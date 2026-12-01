<?php

namespace App\Services;

use App\Exceptions\SocialEmailConflict;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class AuthService
{
    public function __construct(
        private readonly ProfileService $profiles,
    ) {}

    /**
     * Register a new user with a personal profile.
     */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $this->profiles->createPersonalProfile($user, $data['handle'] ?? null);

            return $user;
        });
    }

    /**
     * Find or create a user from a Socialite callback.
     */
    public function findOrCreateSocialUser(string $provider, SocialiteUser $socialUser): User
    {
        $account = SocialAccount::query()
            ->where('provider', $provider)
            ->where('provider_id', (string) $socialUser->getId())
            ->first();

        if ($account) {
            return $account->user;
        }

        return DB::transaction(function () use ($provider, $socialUser) {
            $email = $socialUser->getEmail();
            $providerVerified = $this->providerVerifiedEmail($socialUser);

            $user = $email ? User::query()->where('email', $email)->first() : null;

            if (! $user) {
                $user = new User([
                    'name' => $socialUser->getName() ?: ($socialUser->getNickname() ?: 'User'),
                    'email' => $email,
                ]);
                // Only trust the address if the provider itself verified it.
                $user->email_verified_at = $providerVerified ? now() : null;
                $user->save();

                $this->profiles->createPersonalProfile($user, $socialUser->getNickname());
            } elseif (! $providerVerified || $user->email_verified_at === null) {
                // Link by email only when BOTH sides have proven ownership of
                // it. An unverified existing account may have been squatted by
                // someone else; an unverified provider email proves nothing.
                throw new SocialEmailConflict;
            }

            $user->socialAccounts()->create([
                'provider' => $provider,
                'provider_id' => (string) $socialUser->getId(),
            ]);

            return $user;
        });
    }

    /**
     * Whether the identity provider asserts the email is verified. Google
     * sends `email_verified` (OIDC) or `verified_email` (v2 userinfo); other
     * providers send no such claim, so their emails are treated as unverified.
     */
    private function providerVerifiedEmail(SocialiteUser $socialUser): bool
    {
        if (! $socialUser->getEmail()) {
            return false;
        }

        $raw = method_exists($socialUser, 'getRaw') ? (array) $socialUser->getRaw() : [];
        $claim = $raw['email_verified'] ?? $raw['verified_email'] ?? false;

        return $claim === true || $claim === 'true' || $claim === 1 || $claim === '1';
    }
}
