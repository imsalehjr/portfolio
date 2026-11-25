<?php
$projects = $site['projects'];
$first = $projects[0];
?>
<section class="hero" id="top" aria-labelledby="hero-title">
  <div class="wrap hero-grid">
    <div class="hero-copy">
      <p class="hello">
        <picture>
          <source type="image/avif" srcset="<?= e(url('assets/img/saleh-avatar-96.avif')) ?> 1x, <?= e(url('assets/img/saleh-avatar-192.avif')) ?> 2x">
          <img src="<?= e(url('assets/img/saleh-avatar-96.webp')) ?>" srcset="<?= e(url('assets/img/saleh-avatar-192.webp')) ?> 2x" alt="" width="48" height="48" fetchpriority="high">
        </picture>
        <span>Hoi! Ik ben Saleh, webdeveloper uit <?= e($site['city']) ?>.</span>
      </p>
      <h1 id="hero-title" class="hero-title">
        <span class="hero-line">Nieuwe klanten</span>
        <span class="hero-line">via je website.</span>
        <span class="hero-line hero-for" aria-hidden="true">Voor jouw <span class="swap" data-swap><?= e($first['type']) ?></span>.<svg class="sparkles" viewBox="0 0 60 60"><use href="#i-sparkles"></use></svg></span>
        <span class="sr-only">Voor kapsalons, klusbedrijven, autobedrijven en andere lokale zaken.</span>
      </h1>
      <p class="hero-lead">Ik bouw snelle, veilige websites voor lokale ondernemers. Met online afspraken, offerteformulieren en een beheerpaneel dat je zelf gewoon kunt gebruiken.</p>
      <div class="hero-actions">
        <a class="btn btn-primary btn-large" href="#contact">Vraag een gratis voorstel aan</a>
        <a class="btn btn-ghost btn-large" href="#werk">Bekijk mijn werk</a>
      </div>
      <p class="hero-note"><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg>Gratis en vrijblijvend. Je hoort <?= e($site['response_time']) ?> van me.</p>
    </div>

    <div class="hero-stage" data-stage>
      <div class="stage-devices">
<?php foreach ($projects as $i => $p): ?>
        <div class="stage-item<?= $i === 0 ? ' is-active' : '' ?>" data-slug="<?= e($p['slug']) ?>" data-type="<?= e($p['type']) ?>"<?= $i === 0 ? '' : ' aria-hidden="true"' ?>>
          <div class="device-browser">
            <div class="browser-bar" aria-hidden="true"><span></span><span></span><span></span></div>
            <?= picture($p['desktop'], $p['alt_desktop'], [640, 960], '(min-width: 64em) 34rem, 80vw', $i === 0) ?>
          </div>
          <div class="device-phone">
            <?= picture($p['hero'], 'De website van ' . $p['name'] . ' op een telefoon', [390, 780], '(min-width: 64em) 12rem, 40vw', $i === 0) ?>
          </div>
        </div>
<?php endforeach; ?>
      </div>
      <div class="stage-controls" role="group" aria-label="Kies een voorbeeldwebsite">
<?php foreach ($projects as $i => $p): ?>
        <button type="button" class="stage-tab" data-show="<?= e($p['slug']) ?>" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>"><?= e($p['tab']) ?></button>
<?php endforeach; ?>
        <button type="button" class="stage-pause" data-pause hidden aria-label="Wisselen pauzeren"><svg class="icon" aria-hidden="true"><use href="#i-pause"></use></svg></button>
      </div>
    </div>
  </div>
</section>
