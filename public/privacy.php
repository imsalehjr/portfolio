<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

view('layout', [
    'page' => 'privacy',
    'title' => t('meta.privacy_title'),
    'description' => t('meta.privacy_description'),
    'canonical' => 'privacy',
]);
