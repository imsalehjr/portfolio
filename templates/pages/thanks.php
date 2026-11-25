<section class="page page-simple" aria-labelledby="page-title">
  <div class="wrap narrow">
    <span class="done-mark" aria-hidden="true"><svg class="icon"><use href="#i-check"></use></svg></span>
    <h1 id="page-title"><?= $name !== null ? 'Bedankt, ' . e($name) . '!' : 'Bedankt voor je bericht!' ?></h1>
    <p class="lead">Je aanvraag is verstuurd. Ik lees hem persoonlijk en neem <?= e($site['response_time']) ?> contact met je op.</p>
    <p>Wil je ondertussen al iets laten zien, zoals een website die je mooi vindt of foto’s van je zaak? Stuur het gerust<?= $site['whatsapp'] !== '' ? ' via WhatsApp of' : '' ?> per mail.</p>
    <div class="page-actions">
      <a class="btn btn-primary" href="<?= e(url('')) ?>#werk">Bekijk nog eens mijn werk</a>
      <a class="btn btn-ghost" href="mailto:<?= e($site['email']) ?>">Mail me</a>
    </div>
  </div>
</section>
