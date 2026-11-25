<section class="section process" id="werkwijze" aria-labelledby="werkwijze-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="werkwijze-title"><?= e(t('process.title')) ?></h2>
      <p><?= e(t('process.intro')) ?></p>
    </div>
    <ol class="steps">
<?php foreach (tl('process.steps') as $i => [$title, $text]): ?>
      <li class="step">
        <span class="step-num" aria-hidden="true"><?= $i + 1 ?></span>
        <h3><?= e($title) ?><?php if ($i === 1): ?> <span class="sticker"><?= e(t('process.free')) ?></span><?php endif; ?></h3>
        <p><?= e($text) ?></p>
      </li>
<?php endforeach; ?>
    </ol>
    <div class="process-cta">
      <a class="btn btn-primary btn-large" href="#contact"><?= e(t('process.cta')) ?></a>
    </div>
  </div>
</section>
