<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

start_session();

view('layout', [
    'page' => 'home',
    'title' => 'Saleh Ahmed | Websites voor kappers, klusbedrijven en autobedrijven',
    'description' => 'Ik bouw snelle, veilige websites voor lokale ondernemers. Met online afspraken, offerteformulieren en een eenvoudig beheerpaneel. Vraag een gratis voorstel aan.',
    'canonical' => '',
    'errors' => flash('contact_errors') ?? [],
    'old' => flash('contact_old') ?? [],
    'notice' => flash('contact_notice'),
]);
