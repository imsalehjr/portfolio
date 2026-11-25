<?php

declare(strict_types=1);

final class Lang
{
    public const SUPPORTED = ['nl', 'en'];

    private static string $code = 'nl';
    private static array $strings = [];

    public static function set(string $code): void
    {
        self::$code = in_array($code, self::SUPPORTED, true) ? $code : 'nl';
        self::$strings = require BASE_PATH . '/lang/' . self::$code . '.php';
    }

    public static function code(): string
    {
        return self::$code;
    }

    public static function other(): string
    {
        return self::$code === 'nl' ? 'en' : 'nl';
    }

    public static function get(string $key): mixed
    {
        $value = self::$strings;
        foreach (explode('.', $key) as $part) {
            if (!is_array($value) || !array_key_exists($part, $value)) {
                return $key;
            }
            $value = $value[$part];
        }
        return $value;
    }

    public static function detect(): string
    {
        if (($_GET['lang'] ?? null) === 'en' || ($_POST['lang'] ?? null) === 'en') {
            return 'en';
        }
        $path = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
        $prefix = base_path_url() . '/en';
        return ($path === $prefix || str_starts_with($path, $prefix . '/')) ? 'en' : 'nl';
    }
}
