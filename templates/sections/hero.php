<?php
$projects = $site['projects'];
$first = $projects[0];
$time = t('response_time');
?>
<section class="hero" id="top" aria-labelledby="hero-title">
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <p class="hello">
<?php if ($site['photo']): ?>
        <picture>
          <source type="image/avif" srcset="<?= e(url('assets/img/' . $site['photo'] . '-avatar-96.avif')) ?> 1x, <?= e(url('assets/img/' . $site['photo'] . '-avatar-192.avif')) ?> 2x">
          <img src="<?= e(url('assets/img/' . $site['photo'] . '-avatar-96.webp')) ?>" srcset="<?= e(url('assets/img/' . $site['photo'] . '-avatar-192.webp')) ?> 2x" alt="" width="48" height="48" fetchpriority="high">
        </picture>
<?php else: ?>
        <img class="hello-logo" src="<?= e(url('assets/img/logo.svg')) ?>" alt="" width="48" height="48">
<?php endif; ?>
        <span><?= e(t('hero.hello', ['city' => $site['city']])) ?></span>
      </p>
      <h1 id="hero-title" class="hero-title">
        <span class="hero-line"><?= e(t('hero.line1')) ?></span>
        <span class="hero-line"><?= e(t('hero.line2')) ?></span>
        <span class="hero-line hero-for" aria-hidden="true"><?= e(t('hero.for')) ?> <span class="swap" data-swap><?= e(t('projects.' . $first['slug'] . '.type')) ?></span>.<svg class="sparkles" viewBox="0 0 60 60"><use href="#i-sparkles"></use></svg></span>
        <span class="sr-only"><?= e(t('hero.sr')) ?></span>
      </h1>
      <p class="hero-lead"><?= e(t('hero.lead')) ?></p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-large" href="#contact"><?= e(t('cta.proposal')) ?></a>
        <a class="btn btn-ghost btn-large" href="#werk"><?= e(t('cta.work')) ?></a>
      </div>
      <p class="hero-note"><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg><?= e(t('hero.note', ['time' => $time])) ?></p>
    </div>

    <div class="hero-stage" data-stage>
      <div class="stage-devices">
<?php foreach ($projects as $i => $p): ?>
        <div class="stage-item<?= $i === 0 ? ' is-active' : '' ?>" data-slug="<?= e($p['slug']) ?>" data-type="<?= e(t('projects.' . $p['slug'] . '.type')) ?>"<?= $i === 0 ? '' : ' aria-hidden="true"' ?>>
          <div class="device-browser">
            <div class="browser-bar" aria-hidden="true"><span></span><span></span><span></span></div>
            <?= picture($p['desktop'], t('projects.' . $p['slug'] . '.alt_desktop'), [640, 960], '(min-width: 64em) 34rem, 80vw', $i === 0) ?>
          </div>
          <div class="device-phone">
            <?= picture($p['hero'], t('hero.phone_alt', ['name' => $p['name']]), [390, 780], '(min-width: 64em) 12rem, 40vw', $i === 0) ?>
          </div>
        </div>
<?php endforeach; ?>
      </div>
      <div class="stage-controls" role="group" aria-label="<?= e(t('hero.choose')) ?>">
<?php foreach ($projects as $i => $p): ?>
        <button type="button" class="stage-tab" data-show="<?= e($p['slug']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><?= e(t('projects.' . $p['slug'] . '.tab')) ?></button>
<?php endforeach; ?>
        <button type="button" class="stage-pause" data-pause hidden aria-label="<?= e(t('hero.pause')) ?>" data-label-pause="<?= e(t('hero.pause')) ?>" data-label-play="<?= e(t('hero.play')) ?>"><svg class="icon" aria-hidden="true"><use href="#i-pause"></use></svg></button>
      </div>
    </div>
  </div>
</section>
