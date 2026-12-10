<?php

namespace App\Core;

// Простая защита от CSRF: токен лежит в сессии и в скрытом поле формы
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
        }

        return $_SESSION['csrf_token'];
    }

    public static function check(?string $token): bool
    {
        $saved = $_SESSION['csrf_token'] ?? '';

        return $saved !== '' && is_string($token) && hash_equals($saved, $token);
    }
}
