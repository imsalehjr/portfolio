<?php

declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        start_session();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . e(self::token()) . '">';
    }

    public static function isValid(): bool
    {
        start_session();
        $sent = $_POST['csrf_token'] ?? '';
        $stored = $_SESSION['csrf_token'] ?? '';
        return is_string($sent) && $stored !== '' && hash_equals($stored, $sent);
    }
}
