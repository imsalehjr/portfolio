<section class="section work" id="werk" aria-labelledby="werk-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="werk-title">Dit kan ik voor jouw zaak bouwen</h2>
      <p>Drie demoprojecten voor verzonnen bedrijven. Klik gerust rond: je kunt echt een afspraak inplannen, een offerte aanvragen of een auto zoeken.</p>
    </div>

    <div class="projects">
<?php foreach ($site['projects'] as $i => $p): ?>
      <article class="project project-<?= e($p['slug']) ?>" aria-labelledby="project-<?= e($p['slug']) ?>">
        <div class="project-media">
          <div class="device-browser">
            <div class="browser-bar" aria-hidden="true"><span></span><span></span><span></span></div>
            <?= picture($p['desktop'], $p['alt_desktop'], [640, 960, 1440], '(min-width: 64em) 40rem, 90vw') ?>
          </div>
          <div class="device-phone">
            <?= picture($p['mobile'], $p['alt_mobile'], [390, 780], '(min-width: 64em) 11rem, 34vw') ?>
          </div>
        </div>
        <div class="project-body">
          <p class="tag">Demoproject</p>
          <h3 id="project-<?= e($p['slug']) ?>"><?= e($p['name']) ?></h3>
          <p class="project-pitch"><?= e($p['pitch']) ?></p>
          <ul class="checklist">
<?php foreach ($p['benefits'] as $benefit): ?>
            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg><?= e($benefit) ?></li>
<?php endforeach; ?>
          </ul>
          <p class="project-suited"><strong>Geschikt voor</strong> <?= e($p['suited']) ?></p>
          <div class="project-actions">
<?php if ($p['demo_url'] !== ''): ?>
            <a class="btn btn-dark" href="<?= e($p['demo_url']) ?>" target="_blank" rel="noopener">Bekijk live demo<span class="sr-only"> van <?= e($p['name']) ?> (opent in een nieuw tabblad)</span><svg class="icon" aria-hidden="true"><use href="#i-external"></use></svg></a>
<?php else: ?>
            <span class="soon">Live demo staat binnenkort online</span>
<?php endif; ?>
            <a class="text-link" href="#contact">Zoiets voor mijn zaak<span class="sr-only">: neem contact op</span></a>
          </div>
        </div>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
