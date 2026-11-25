<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

http_response_code(404);

view('layout', [
    'page' => 'notfound',
    'title' => 'Pagina niet gevonden | Saleh Ahmed',
    'description' => 'Deze pagina bestaat niet (meer).',
    'canonical' => '',
    'noindex' => true,
]);
