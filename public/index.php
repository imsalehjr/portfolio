<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

start_session();

view('layout', [
    'page' => 'home',
    'title' => t('meta.home_title'),
    'description' => t('meta.home_description'),
    'canonical' => '',
    'errors' => flash('contact_errors') ?? [],
    'old' => flash('contact_old') ?? [],
    'notice' => flash('contact_notice'),
]);
