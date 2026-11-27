<section class="section prices" id="prijzen" aria-labelledby="prijzen-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="prijzen-title"><?= e(t('prices.title')) ?></h2>
      <p><?= e(t('prices.intro')) ?></p>
    </div>
    <p class="intro-offer"><span class="sticker"><?= e(t('prices.offer_tag')) ?></span> <?= e(t('prices.offer')) ?></p>
    <ul class="plans">
<?php foreach (tl('prices.plans') as $i => $plan): ?>
      <li class="plan<?= $i === 1 ? ' plan-featured' : '' ?>">
        <h3 class="plan-name"><?= e($plan['name']) ?><?php if ($i === 1): ?> <span class="sticker"><?= e(t('prices.pick')) ?></span><?php endif; ?></h3>
        <p class="plan-for"><?= e($plan['for']) ?></p>
        <p class="plan-price"><?php if ($plan['from']): ?><span class="plan-from"><?= e(t('prices.from')) ?></span> <?php endif; ?><span class="plan-amount"><?= e($plan['price']) ?></span></p>
        <ul class="plan-list">
<?php foreach ($plan['items'] as $item): ?>
          <li><svg class="icon" aria-hidden="true"><use href="#i-check"></use></svg><?= e($item) ?></li>
<?php endforeach; ?>
        </ul>
<?php if ($i === 2): ?>
        <a class="plan-link" href="#werk"><?= e(t('prices.demo_link')) ?></a>
<?php endif; ?>
      </li>
<?php endforeach; ?>
    </ul>
    <div class="care">
      <div class="care-text">
        <h3><?= e(t('prices.care.name')) ?></h3>
        <p><?= e(t('prices.care.text')) ?></p>
      </div>
      <p class="care-price"><span class="plan-amount"><?= e(t('prices.care.price')) ?></span> <span class="care-per"><?= e(t('prices.care.per')) ?></span></p>
    </div>
    <div class="prices-foot">
      <p><?= e(t('prices.note')) ?></p>
      <a class="btn btn-primary btn-large" href="#contact"><?= e(t('cta.proposal')) ?></a>
    </div>
  </div>
</section>
