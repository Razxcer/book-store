<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService
{
    private const CODE_TTL_MINUTES = 5;

    public function sendCode(string $contact): void
    {
        $code = (string) random_int(1000, 9999);

        Cache::put($this->getCacheKey($contact), $code, now()->addMinutes(self::CODE_TTL_MINUTES));
        Cache::forget($this->getAttemptsKey($contact));

        $contactType = filter_var($contact, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $sender = app("code.sender.{$contactType}");
        $sender->send($contact, $code);
    }

    public function verifyCode(string $contact, string $code): array
    {
        $cacheKey = $this->getCacheKey($contact);
        $cachedCode = Cache::get($cacheKey);
        $attemptsKey = $this->getAttemptsKey($contact);
        $attempts = Cache::get($attemptsKey);

        if ($cachedCode === null) {
            throw ValidationException::withMessages([
                'code' => ['Введён истёкший код подтверждения'],
            ]);
        }

        if ($cachedCode != $code) {
            if ($attempts === null) {
                Cache::put($attemptsKey, 1, now()->addMinutes(self::CODE_TTL_MINUTES));
            } else {
                $attempts += 1;
                $attempts >= 5
                ? Cache::deleteMultiple([$cacheKey, $attemptsKey])
                : Cache::put($attemptsKey, $attempts, now()->addMinutes(self::CODE_TTL_MINUTES));
            }

            throw ValidationException::withMessages([
                'code' => ['Введён неверный код подтверждения'],
            ]);

        }

        Cache::deleteMultiple([$cacheKey, $attemptsKey]);

        $field = filter_var($contact, FILTER_VALIDATE_EMAIL) !== false ? 'email' : 'phone';

        $user = User::firstOrCreate(
            [$field => $contact],
            [$field . '_verified_at' => now()]
        );

        $token = $user->createToken('auth-token')->plainTextToken;

        event(new Login('sanctum', $user, false));

        return [
            'token' => $token,
            'user' => $user,
        ];

    }

    public function logout(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
    }

    private function getCacheKey(string $contact): string
    {
        return "auth_otp:{$contact}";
    }

    private function getAttemptsKey(string $contact): string
    {
        return "auth_otp_attempts:{$contact}";
    }
}
