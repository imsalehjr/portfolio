<section class="page page-simple" aria-labelledby="page-title">
  <div class="wrap narrow">
    <span class="done-mark" aria-hidden="true"><svg class="icon"><use href="#i-check"></use></svg></span>
    <h1 id="page-title"><?= e($name !== null ? t('thanks.title_name', ['name' => $name]) : t('thanks.title')) ?></h1>
    <p class="lead"><?= e(t('thanks.lead', ['time' => t('response_time')])) ?></p>
    <p><?= e(t('thanks.body')) ?></p>
    <div class="page-actions">
      <a class="btn btn-primary" href="<?= e(lurl('#werk')) ?>"><?= e(t('thanks.work')) ?></a>
      <a class="btn btn-ghost" href="mailto:<?= e($site['email']) ?>"><?= e(t('thanks.mail')) ?></a>
    </div>
  </div>
</section>
