<?php
$noindex = $noindex ?? false;
$path = $canonical ?? '';
$canonicalUrl = absolute_url(lang_path($path));
$isHome = $page === 'home';
$home = $isHome ? '' : lurl('');
$other = Lang::other();
$switchPath = in_array($page, ['home', 'privacy'], true) ? $path : '';
?>
<!DOCTYPE html>
<html lang="<?= e(Lang::code()) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($description) ?>">
<?php if ($noindex): ?>
<meta name="robots" content="noindex">
<?php else: ?>
<link rel="canonical" href="<?= e($canonicalUrl) ?>">
<link rel="alternate" hreflang="nl" href="<?= e(absolute_url(lang_path($path, 'nl'))) ?>">
<link rel="alternate" hreflang="en" href="<?= e(absolute_url(lang_path($path, 'en'))) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e(absolute_url(lang_path($path, 'nl'))) ?>">
<?php endif; ?>
<meta name="theme-color" content="#f6f5f9" data-theme-color>
<meta property="og:type" content="website">
<meta property="og:locale" content="<?= e(t('locale')) ?>">
<meta property="og:site_name" content="Saleh Ahmed">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($description) ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:image" content="<?= e(absolute_url('assets/img/og.jpg')) ?>">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="<?= e(t('meta.og_alt')) ?>">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="<?= e(url('favicon.svg')) ?>" type="image/svg+xml">
<link rel="icon" href="<?= e(url('favicon.ico')) ?>" sizes="32x32">
<link rel="apple-touch-icon" href="<?= e(url('apple-touch-icon.png')) ?>">
<link rel="preload" href="<?= e(url('assets/fonts/bricolage-grotesque.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= e(url('assets/fonts/geist.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<script src="<?= e(asset('js/theme.js')) ?>"></script>
<link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
<script src="<?= e(asset('js/app.js')) ?>" data-motion="<?= e(asset('js/motion.js')) ?>" defer></script>
<?php if (Env::get('APP_ENV') === 'production' && ($site['umami_id'] ?? '') !== ''): ?>
<script src="https://cloud.umami.is/script.js" data-website-id="<?= e($site['umami_id']) ?>" data-domains="salehahmed.nl" defer></script>
<?php endif; ?>
<?php if ($isHome): ?>
<script type="application/ld+json"><?= json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        array_filter([
            '@type' => 'Person',
            '@id' => absolute_url('#saleh'),
            'name' => $site['name'],
            'jobTitle' => t('meta.job'),
            'url' => absolute_url(lang_path('')),
            'email' => 'mailto:' . $site['email'],
            'affiliation' => ['@type' => 'CollegeOrUniversity', 'name' => 'Fontys Hogescholen'],
            'knowsAbout' => ['Webdevelopment', 'PHP', 'Websites voor ondernemers'],
            'knowsLanguage' => ['nl', 'en', 'ar'],
            'image' => $site['photo'] ? absolute_url('assets/img/' . $site['photo'] . '-640.webp') : null,
        ]),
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
            'areaServed' => ['@type' => 'Country', 'name' => t('meta.country')],
            'knowsLanguage' => ['nl', 'en', 'ar'],
            'address' => ['@type' => 'PostalAddress', 'addressLocality' => $site['city'], 'addressRegion' => 'Noord-Brabant', 'addressCountry' => 'NL'],
        ]),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endif; ?>
</head>
<body class="page-<?= e($page) ?>">
<?php view('icons'); ?>
<a class="skip-link" href="#main"><?= e(t('nav.skip')) ?></a>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="<?= e($home !== '' ? $home : '#top') ?>">
      <img class="brand-logo" src="<?= e(url('assets/img/logo.svg')) ?>" alt="" width="40" height="40">
      <span class="brand-name">Saleh Ahmed</span>
    </a>
    <nav class="site-nav" aria-label="<?= e(t('nav.main')) ?>">
      <ul>
        <li><a href="<?= e($home) ?>#werk"><?= e(t('nav.work')) ?></a></li>
        <li><a href="<?= e($home) ?>#diensten"><?= e(t('nav.services')) ?></a></li>
        <li><a href="<?= e($home) ?>#prijzen"><?= e(t('nav.prices')) ?></a></li>
        <li><a href="<?= e($home) ?>#werkwijze"><?= e(t('nav.process')) ?></a></li>
        <li><a href="<?= e($home) ?>#over"><?= e(t('nav.about')) ?></a></li>
      </ul>
    </nav>
    <div class="header-actions">
      <a class="lang-toggle is-<?= e(Lang::code()) ?>" href="<?= e(lurl($switchPath, $other)) ?>" hreflang="<?= e($other) ?>" lang="<?= e($other) ?>" data-lang-toggle>
        <span class="lang-thumb" aria-hidden="true"></span>
        <span class="lang-opt" data-opt="nl" aria-hidden="true">NL</span>
        <span class="lang-opt" data-opt="en" aria-hidden="true">EN</span>
        <span class="sr-only"><?= e(t('nav.switch_label')) ?></span>
      </a>
      <button type="button" class="theme-toggle" data-theme-toggle aria-pressed="false" hidden>
        <svg class="icon icon-moon" aria-hidden="true"><use href="#i-moon"></use></svg>
        <svg class="icon icon-sun" aria-hidden="true"><use href="#i-sun"></use></svg>
        <span class="sr-only"><?= e(t('nav.dark')) ?></span>
      </button>
      <a class="btn btn-small btn-primary header-cta" href="<?= e($home) ?>#contact"><?= e(t('nav.contact')) ?></a>
    </div>
  </div>
</header>
<main id="main" tabindex="-1">
<?php
if ($isHome) {
    view('sections/hero');
    view('sections/work');
    view('sections/services');
    view('sections/prices');
    view('sections/process');
    view('sections/why');
    view('sections/about');
    view('sections/contact', ['errors' => $errors, 'old' => $old, 'notice' => $notice]);
} else {
    view('pages/' . $page . ($page === 'privacy' ? '.' . Lang::code() : ''), get_defined_vars());
}
?>
</main>
<footer class="site-footer">
  <div class="wrap footer-inner">
    <div class="footer-brand">
      <p class="footer-name">Saleh Ahmed</p>
      <p><?= e(t('footer.tagline')) ?></p>
    </div>
    <nav aria-label="<?= e(t('nav.footer')) ?>">
      <ul class="footer-links">
        <li><a href="<?= e($home) ?>#werk"><?= e(t('nav.work')) ?></a></li>
        <li><a href="<?= e($home) ?>#contact"><?= e(t('nav.contact')) ?></a></li>
        <li><a href="mailto:<?= e($site['email']) ?>" data-umami-event="email-click"><?= e($site['email']) ?></a></li>
        <li><a href="<?= e(lurl('privacy')) ?>"><?= e(t('footer.privacy')) ?></a></li>
      </ul>
    </nav>
    <p class="footer-note"><?= e(t('footer.note')) ?></p>
    <p class="footer-copy">&copy; <?= date('Y') ?> Saleh Ahmed</p>
  </div>
</footer>
<?php if ($page !== 'thanks'): ?>
<aside class="sticky-cta" data-sticky-cta aria-label="<?= e(t('nav.quick')) ?>">
  <a class="btn btn-primary" href="<?= e($home) ?>#contact"><?= e(t('cta.proposal')) ?></a>
<?php if ($site['whatsapp'] !== ''): ?>
  <a class="btn btn-icon btn-whatsapp" href="<?= e(whatsapp_url($site)) ?>" rel="noopener" data-umami-event="whatsapp-click" aria-label="<?= e(t('nav.whatsapp_label')) ?>"><svg aria-hidden="true" class="icon"><use href="#i-whatsapp"></use></svg></a>
<?php endif; ?>
</aside>
<?php endif; ?>
</body>
</html>
