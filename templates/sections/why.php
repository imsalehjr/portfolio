<section class="section why" id="waarom" aria-labelledby="waarom-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="waarom-title"><?= e(t('why.title')) ?></h2>
      <p><?= e(t('why.intro')) ?></p>
    </div>
    <ul class="reasons">
<?php foreach (tl('why.items') as [$icon, $title, $text]): ?>
      <li class="reason">
        <svg class="reason-icon" aria-hidden="true"><use href="#<?= e($icon) ?>"></use></svg>
        <h3><?= e($title) ?></h3>
        <p><?= e($text) ?></p>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
