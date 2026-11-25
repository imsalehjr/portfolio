<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

http_response_code(404);

view('layout', [
    'page' => 'notfound',
    'title' => t('meta.notfound_title'),
    'description' => t('meta.notfound_description'),
    'canonical' => '',
    'noindex' => true,
]);
