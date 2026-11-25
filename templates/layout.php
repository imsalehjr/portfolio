<?php
$noindex = $noindex ?? false;
$canonicalUrl = absolute_url($canonical ?? '');
$isHome = $page === 'home';
$home = $isHome ? '' : url('');
?>
<!DOCTYPE html>
<html lang="nl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if ($noindex): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<link rel="canonical" href="<?= e($canonicalUrl) ?>">
<?php endif; ?>
<meta name="theme-color" content="#f6f5f9" data-theme-color>
<meta property="og:type" content="website">
<meta property="og:locale" content="nl_NL">
<meta property="og:site_name" content="Saleh Ahmed">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:image" content="<?= e(absolute_url('assets/img/og.jpg')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Saleh Ahmed: websites voor lokale ondernemers">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= e(url('favicon.svg')) ?>" type="image/svg+xml">
<link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="32x32">
<link rel="apple-touch-icon" href="<?= e(url('apple-touch-icon.png')) ?>">
<link rel="preload" href="<?= e(url('assets/fonts/bricolage-grotesque.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(url('assets/fonts/geist.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<script src="<?= e(asset('js/theme.js')) ?>"></script>
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
<?php if ($isHome): ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Person',
            '@id' => absolute_url('#saleh'),
            'name' => $site['name'],
            'jobTitle' => 'Webdeveloper',
            'url' => absolute_url(),
            'email' => 'mailto:' . $site['email'],
            'affiliation' => ['@type' => 'CollegeOrUniversity', 'name' => 'Fontys Hogescholen'],
            'knowsAbout' => ['Webdevelopment', 'PHP', 'Websites voor ondernemers'],
            'knowsLanguage' => ['nl', 'en', 'ar'],
            'image' => absolute_url('assets/img/saleh-640.webp'),
        ],
        array_filter([
            '@type' => 'ProfessionalService',
            '@id' => absolute_url('#dienst'),
            'name' => $site['name'] . ' Websites',
            'description' => $description,
            'url' => absolute_url(),
            'email' => $site['email'],
            'telephone' => $site['whatsapp'] !== '' ? '+' . $site['whatsapp'] : null,
            'image' => absolute_url('assets/img/og.jpg'),
            'founder' => ['@id' => absolute_url('#saleh')],
            'areaServed' => ['@type' => 'Country', 'name' => 'Nederland'],
            'knowsLanguage' => ['nl', 'en', 'ar'],
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => $site['city'], 'addressRegion' => 'Noord-Brabant', 'addressCountry' => 'NL'],
        ]),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?>
</head>
<body class="page-<?= e($page) ?>">
<?php view('icons'); ?>
<a class="skip-link" href="#main">Direct naar de inhoud</a>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="<?= e($home !== '' ? $home : '#top') ?>">
      <span class="brand-mark" aria-hidden="true">SA</span>
      <span class="brand-name">Saleh Ahmed</span>
    </a>
    <nav class="site-nav" aria-label="Hoofdmenu">
      <ul>
        <li><a href="<?= e($home) ?>#werk">Werk</a></li>
        <li><a href="<?= e($home) ?>#diensten">Diensten</a></li>
        <li><a href="<?= e($home) ?>#werkwijze">Werkwijze</a></li>
        <li><a href="<?= e($home) ?>#over">Over mij</a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false" hidden>
        <svg class="icon icon-moon" aria-hidden="true"><use href="#i-moon"></use></svg>
        <svg class="icon icon-sun" aria-hidden="true"><use href="#i-sun"></use></svg>
        <span class="sr-only">Donkere modus</span>
      </button>
      <a class="btn btn-small btn-primary header-cta" href="<?= e($home) ?>#contact">Contact</a>
    </div>
  </div>
</header>
<main id="main" tabindex="-1">
<?php
if ($isHome) {
    view('sections/hero');
    view('sections/work');
    view('sections/services');
    view('sections/process');
    view('sections/why');
    view('sections/about');
    view('sections/contact', ['errors' => $errors, 'old' => $old, 'notice' => $notice]);
} else {
    view('pages/' . $page, get_defined_vars());
}
?>
</main>
<footer class="site-footer">
  <div class="wrap footer-inner">
    <div class="footer-brand">
      <p class="footer-name">Saleh Ahmed</p>
      <p>Websites voor lokale ondernemers. Persoonlijk geregeld, zonder vakjargon.</p>
    </div>
    <nav aria-label="Footer">
      <ul class="footer-links">
        <li><a href="<?= e($home) ?>#werk">Werk</a></li>
        <li><a href="<?= e($home) ?>#contact">Contact</a></li>
        <li><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></li>
        <li><a href="<?= e(url('privacy')) ?>">Privacyverklaring</a></li>
      </ul>
    </nav>
    <p class="footer-note">Vonk Barbershop, Stevig Klus &amp; Renovatie en Rijdwerk Occasions zijn demoprojecten met verzonnen bedrijfsnamen. Ze laten zien wat ik voor jouw zaak kan bouwen.</p>
    <p class="footer-copy">&copy; <?= date('Y') ?> Saleh Ahmed</p>
  </div>
</footer>
<?php if ($page !== 'thanks'): ?>
<aside class="sticky-cta" data-sticky-cta aria-label="Snel contact">
  <a class="btn btn-primary" href="<?= e($home) ?>#contact">Vraag een gratis voorstel aan</a>
<?php if ($site['whatsapp'] !== ''): ?>
  <a class="btn btn-icon btn-whatsapp" href="<?= e(whatsapp_url($site)) ?>" rel="noopener" aria-label="Stuur me een WhatsApp-bericht"><svg aria-hidden="true" class="icon"><use href="#i-whatsapp"></use></svg></a>
<?php endif; ?>
</aside>
<?php endif; ?>
</body>
</html>
