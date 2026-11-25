<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

view('layout', [
    'page' => 'privacy',
    'title' => 'Privacyverklaring | Saleh Ahmed',
    'description' => 'Wat er gebeurt met de gegevens die je via deze website verstuurt.',
    'canonical' => 'privacy',
]);
