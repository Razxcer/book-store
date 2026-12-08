<?php

use App\Mail\VerificationCodeMail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

test('Успешная отправка кода на валидный контакт', function (): void {
    Mail::fake();

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => 'test@example.com',
    ])->assertOk();

    expect(Cache::has('auth_otp:test@example.com'))->toBeTrue();

    Mail::assertQueued(VerificationCodeMail::class);
});

test('Ошибка валидации при передаче пустого контакта', function (): void {
    $response = $this->postJson('/api/v1/auth/send-code', [
        'contact' => '', ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['contact']);

});

test('Успешный вход с правильным кодом и получение токена Sanctum', function (): void {
    $this->postJson('/api/v1/auth/send-code', [
        'contact' => 'test@example.com',
    ])->assertOk();

    $code = Cache::get('auth_otp:test@example.com');

    $response = $this->postJson('/api/v1/auth/verify-code', [
        'contact' => 'test@example.com',
        'code' => $code,
    ]);

    $response->assertOk()
        ->assertJsonStructure([
            'data' => [
                'access_token',
                'token_type',
                'user',
            ],
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
    ]);
    expect(Cache::has('auth_otp:test@example.com'))->toBeFalse();
});

test('Ошибка 422 при вводе неверного или просроченного кода', function (): void {
    Cache::put('auth_otp:test@example.com', '1234', now()->addMinutes(5));

    // Неверный код
    $this->postJson('/api/v1/auth/verify-code', [
        'contact' => 'test@example.com',
        'code' => '0000',
    ])->assertUnprocessable();

    $this->travel(6)->minutes();

    // Просроченный код
    $this->postJson('/api/v1/auth/verify-code', [
        'contact' => 'test@example.com',
        'code' => '1234',
    ])->assertUnprocessable();
});

test('После 5 неверных попыток даже верный код не принимается', function (): void {
    Cache::put('auth_otp:test@example.com', '1234', now()->addMinutes(5));

    for ($i = 0; $i < 5; $i++) {
        $this->postJson('/api/v1/auth/verify-code', [
            'contact' => 'test@example.com',
            'code' => '0000',
        ])->assertUnprocessable();
    }

    // 6-я попытка с правильным кодом отклоняется
    $this->postJson('/api/v1/auth/verify-code', [
        'contact' => 'test@example.com',
        'code' => '1234',
    ])->assertUnprocessable();
});

test('Повторный запрос кода раньше, чем через минуту, возвращает ошибку 429', function (): void {
    Cache::put('auth_otp:test@example.com', '1234', now()->addMinutes(5));

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => 'test@example.com',
    ])->assertOk();

    $this->travel(10)->seconds();

    $this->postJson('/api/v1/auth/send-code', [
        'contact' => 'test@example.com',
    ])->assertTooManyRequests();
});
