<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

header('Content-Type: text/plain; charset=UTF-8');
echo "User-agent: *\n";
echo Env::get('APP_ENV') === 'production' ? "Disallow:\n" : "Disallow: /\n";
echo "\nSitemap: " . absolute_url('sitemap.xml') . "\n";
