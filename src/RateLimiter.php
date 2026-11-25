<?php

declare(strict_types=1);

final class RateLimiter
{
    private const WINDOW = 3600;
    private const RETENTION = 86400;

    public static function tooMany(string $action, int $max): bool
    {
        return count(self::hits($action)) >= $max;
    }

    public static function hit(string $action): void
    {
        $hits = self::hits($action);
        $hits[] = time();
        file_put_contents(self::file($action), json_encode($hits), LOCK_EX);
    }

    public static function purge(): void
    {
        foreach (glob(BASE_PATH . '/storage/ratelimit/*.json') ?: [] as $file) {
            if (filemtime($file) < time() - self::RETENTION) {
                @unlink($file);
            }
        }
    }

    private static function hits(string $action): array
    {
        $since = time() - self::WINDOW;
        return array_values(array_filter(self::read(self::file($action)), static fn ($t) => is_int($t) && $t > $since));
    }

    private static function read(string $file): array
    {
        if (!is_file($file)) {
            return [];
        }
        $data = json_decode((string) file_get_contents($file), true);
        return is_array($data) ? $data : [];
    }

    private static function file(string $action): string
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $key = hash_hmac('sha256', $action . '|' . $ip, (string) Env::get('APP_KEY'));
        return BASE_PATH . '/storage/ratelimit/' . $key . '.json';
    }
}
