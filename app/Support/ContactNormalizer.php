<?php

namespace App\Support;

use Illuminate\Support\Str;

class ContactNormalizer
{
    public static function email(?string $email): ?string
    {
        if ($email === null || trim($email) === '') {
            return null;
        }

        return Str::lower(trim($email));
    }

    public static function phone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        // Оставляем только цифры
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if ($digits === '') {
            return null;
        }

        // Если номер начинается с 8 (например, 89991234567) — меняем на 7
        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7' . substr($digits, 1);
        }

        // Если ввели 10 цифр без кода страны (9991234567) — добавляем 7
        if (strlen($digits) === 10) {
            $digits = '7' . $digits;
        }

        return '+' . $digits;
    }

    /**
     * Универсальный метод, если на вход пришла строка (email или телефон).
     */
    public static function contact(string $contact): string
    {
        return filter_var(trim($contact), FILTER_VALIDATE_EMAIL) !== false
            ? (string) self::email($contact)
            : (string) self::phone($contact);
    }
}
