<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

start_session();
$name = $_SESSION['sent_name'] ?? null;
unset($_SESSION['sent_name']);

header('X-Robots-Tag: noindex');

view('layout', [
    'page' => 'thanks',
    'title' => 'Bedankt voor je bericht | Saleh Ahmed',
    'description' => 'Je bericht is verstuurd.',
    'canonical' => 'bedankt',
    'noindex' => true,
    'name' => is_string($name) ? $name : null,
]);
