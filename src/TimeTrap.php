<?php

declare(strict_types=1);

final class TimeTrap
{
    private const MIN_SECONDS = 3;
    private const MAX_SECONDS = 7200;

    public static function token(): string
    {
        $time = (string) time();
        return $time . '.' . self::sign($time);
    }

    public static function field(): string
    {
        return '<input type="hidden" name="form_ts" value="' . e(self::token()) . '">';
    }

    public static function isHuman(mixed $token): bool
    {
        if (!is_string($token) || !preg_match('/^(\d{10})\.([a-f0-9]{64})$/', $token, $m)) {
            return false;
        }
        if (!hash_equals(self::sign($m[1]), $m[2])) {
            return false;
        }
        $age = time() - (int) $m[1];
        return $age >= self::MIN_SECONDS && $age <= self::MAX_SECONDS;
    }

    private static function sign(string $time): string
    {
        return hash_hmac('sha256', 'contact-form|' . $time, (string) Env::get('APP_KEY'));
    }
}
