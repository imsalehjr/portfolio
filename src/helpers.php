<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_path_url(): string
{
    $path = (string) parse_url((string) Env::get('APP_URL', ''), PHP_URL_PATH);
    return rtrim($path, '/');
}

function url(string $path = ''): string
{
    return base_path_url() . '/' . ltrim($path, '/');
}

function t(string $key, array $vars = []): string
{
    $value = Lang::get($key);
    $text = is_string($value) ? $value : $key;
    foreach ($vars as $name => $replacement) {
        $text = str_replace('{' . $name . '}', (string) $replacement, $text);
    }
    return $text;
}

function tl(string $key): array
{
    $value = Lang::get($key);
    return is_array($value) ? $value : [];
}

function lang_path(string $path = '', ?string $lang = null): string
{
    $lang ??= Lang::code();
    $path = ltrim($path, '/');
    return $lang === 'en' ? 'en' . ($path === '' || $path[0] === '#' ? '/' . $path : '/' . $path) : $path;
}

function lurl(string $path = '', ?string $lang = null): string
{
    return url(lang_path($path, $lang));
}

function absolute_url(string $path = ''): string
{
    return rtrim((string) Env::get('APP_URL', ''), '/') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $useMin = Env::get('APP_ENV', 'production') !== 'local';
    if ($useMin && preg_match('/\.(css|js)$/', $path)) {
        $min = preg_replace('/\.(css|js)$/', '.min.$1', $path);
        if (is_file(BASE_PATH . '/public/assets/' . $min)) {
            $path = $min;
        }
    }
    $file = BASE_PATH . '/public/assets/' . $path;
    $version = is_file($file) ? substr(md5((string) filemtime($file)), 0, 8) : '1';
    return url('assets/' . $path) . '?v=' . $version;
}

function start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function view(string $template, array $data = []): void
{
    global $site;
    extract($data, EXTR_SKIP);
    require BASE_PATH . '/templates/' . $template . '.php';
}

function redirect(string $path): never
{
    header('Location: ' . lurl($path), true, 303);
    exit;
}

function flash(string $key, mixed $value = null): mixed
{
    start_session();
    if (func_num_args() === 2) {
        $_SESSION['flash'][$key] = $value;
        return null;
    }
    $stored = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $stored;
}

function whatsapp_url(array $site): string
{
    return 'https://wa.me/' . rawurlencode($site['whatsapp']) . '?text=' . rawurlencode(t('contact.whatsapp_text'));
}

function picture(string $name, string $alt, array $widths, string $sizes, bool $eager = false, string $class = ''): string
{
    $dir = BASE_PATH . '/public/assets/img/work/';
    $max = max($widths);
    $dims = is_file($dir . $name . '-' . $max . '.webp') ? getimagesize($dir . $name . '-' . $max . '.webp') : [0, 0];
    $set = static function (string $ext) use ($name, $widths): string {
        $parts = [];
        foreach ($widths as $w) {
            $parts[] = url('assets/img/work/' . $name . '-' . $w . '.' . $ext) . ' ' . $w . 'w';
        }
        return implode(', ', $parts);
    };
    $loading = $eager ? 'eager" fetchpriority="high' : 'lazy';
    return '<picture>'
        . '<source type="image/avif" srcset="' . e($set('avif')) . '" sizes="' . e($sizes) . '">'
        . '<source type="image/webp" srcset="' . e($set('webp')) . '" sizes="' . e($sizes) . '">'
        . '<img src="' . e(url('assets/img/work/' . $name . '-' . $max . '.webp')) . '" alt="' . e($alt) . '"'
        . ' width="' . (int) $dims[0] . '" height="' . (int) $dims[1] . '"'
        . ' loading="' . $loading . '" decoding="async"' . ($class !== '' ? ' class="' . e($class) . '"' : '') . '>'
        . '</picture>';
}
