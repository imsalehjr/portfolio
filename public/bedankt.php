<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

start_session();
$name = $_SESSION['sent_name'] ?? null;
unset($_SESSION['sent_name']);

header('X-Robots-Tag: noindex');

view('layout', [
    'page' => 'thanks',
    'title' => t('meta.thanks_title'),
    'description' => t('meta.thanks_description'),
    'canonical' => 'bedankt',
    'noindex' => true,
    'name' => is_string($name) ? $name : null,
]);
