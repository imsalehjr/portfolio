<section class="section services" id="diensten" aria-labelledby="diensten-title">
  <div class="wrap services-grid">
    <div class="services-intro">
      <h2 id="diensten-title"><?= e(t('services.title')) ?></h2>
      <p><?= e(t('services.intro')) ?></p>
      <a class="btn btn-primary" href="#contact"><?= e(t('cta.proposal')) ?></a>
    </div>
    <ul class="service-list">
<?php foreach (tl('services.items') as [$icon, $title, $text]): ?>
      <li class="service">
        <svg class="service-icon" aria-hidden="true"><use href="#<?= e($icon) ?>"></use></svg>
        <div>
          <h3><?= e($title) ?></h3>
          <p><?= e($text) ?></p>
        </div>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
