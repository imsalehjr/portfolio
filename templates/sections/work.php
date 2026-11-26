<section class="section work" id="werk" aria-labelledby="werk-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="werk-title"><?= e(t('work.title')) ?></h2>
      <p><?= e(t('work.intro')) ?></p>
    </div>

    <div class="projects">
<?php foreach ($site['projects'] as $i => $p): $k = 'projects.' . $p['slug'] . '.'; ?>
      <article class="project project-<?= e($p['slug']) ?>" aria-labelledby="project-<?= e($p['slug']) ?>">
        <div class="project-media">
          <div class="device-browser">
            <div class="browser-bar" aria-hidden="true"><span></span><span></span><span></span></div>
            <?= picture($p['desktop'], t($k . 'alt_desktop'), [640, 960, 1440], '(min-width: 64em) 40rem, 90vw') ?>
          </div>
          <div class="device-phone">
            <?= picture($p['mobile'], t($k . 'alt_mobile'), [390, 780], '(min-width: 64em) 11rem, 34vw') ?>
          </div>
        </div>
        <div class="project-body">
          <p class="tag"><?= e(t('work.tag')) ?></p>
          <h3 id="project-<?= e($p['slug']) ?>"><?= e($p['name']) ?></h3>
          <p class="project-pitch"><?= e(t($k . 'pitch')) ?></p>
          <ul class="checklist">
<?php foreach (tl($k . 'benefits') as $benefit): ?>
            <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg><?= e($benefit) ?></li>
<?php endforeach; ?>
          </ul>
          <p class="project-suited"><strong><?= e(t('work.suited')) ?></strong> <?= e(t($k . 'suited')) ?></p>
          <div class="project-actions">
<?php if ($p['demo_url'] !== ''): ?>
            <a class="btn btn-dark" href="<?= e($p['demo_url']) ?>" target="_blank" rel="noopener" data-umami-event="demo-click" data-umami-event-project="<?= e($p['slug']) ?>"><?= e(t('work.demo')) ?><span class="sr-only"><?= e(t('work.demo_sr', ['name' => $p['name']])) ?></span><svg class="icon" aria-hidden="true"><use href="#i-external"></use></svg></a>
<?php else: ?>
            <span class="soon"><?= e(t('work.soon')) ?></span>
<?php endif; ?>
            <a class="text-link" href="#contact"><?= e(t('work.mine')) ?><span class="sr-only"><?= e(t('work.mine_sr')) ?></span></a>
          </div>
        </div>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>
