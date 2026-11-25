<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

header('Content-Type: application/xml; charset=UTF-8');
$pages = ['' => '1.0', 'en/' => '0.8', 'privacy' => '0.3', 'en/privacy' => '0.2'];
$lastmod = date('Y-m-d', (int) filemtime(BASE_PATH . '/templates/sections/work.php'));
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $path => $priority) {
    echo '  <url><loc>' . e(absolute_url($path)) . '</loc><lastmod>' . $lastmod . '</lastmod><priority>' . $priority . "</priority></url>\n";
}
echo "</urlset>\n";
