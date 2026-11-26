<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/src/Env.php';
require BASE_PATH . '/src/helpers.php';
require BASE_PATH . '/src/Lang.php';
require BASE_PATH . '/src/Csrf.php';
require BASE_PATH . '/src/TimeTrap.php';
require BASE_PATH . '/src/RateLimiter.php';
require BASE_PATH . '/src/ContactForm.php';
require BASE_PATH . '/src/Mailer.php';

require BASE_PATH . '/lib/PHPMailer/Exception.php';
require BASE_PATH . '/lib/PHPMailer/PHPMailer.php';
require BASE_PATH . '/lib/PHPMailer/SMTP.php';

Env::load(BASE_PATH . '/.env');

date_default_timezone_set('Europe/Amsterdam');

$isLocal = Env::get('APP_ENV', 'production') === 'local';
ini_set('display_errors', $isLocal ? '1' : '0');
error_reporting(E_ALL);

if (strlen((string) Env::get('APP_KEY')) < 32) {
    http_response_code(500);
    exit('APP_KEY is missing or too short in .env.');
}

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self'; script-src 'self' https://cloud.umami.is; font-src 'self'; connect-src 'self' https://gateway.umami.is; form-action 'self'; frame-ancestors 'none'; base-uri 'self'; object-src 'none'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), interest-cohort=()');
header('X-Frame-Options: DENY');
if ($isHttps) {
    header('Strict-Transport-Security: max-age=31536000');
}

session_name('sa_session');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

$site = require BASE_PATH . '/config/site.php';

Lang::set(Lang::detect());
