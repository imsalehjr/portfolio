<?php
$steps = [
    ['Kennismaken', 'Je stuurt een bericht of belt. We bespreken wat je zaak nodig heeft en wat je wilt bereiken.'],
    ['Voorstel', 'Je krijgt een duidelijk voorstel: wat ik maak, wat het kost en wanneer het klaar is. Gratis en vrijblijvend.'],
    ['Bouwen', 'Ik bouw je website en je kijkt tussendoor mee. Wat je anders wilt, pas ik aan.'],
    ['Online', 'Je website gaat live op je eigen adres. Ik laat zien hoe alles werkt en blijf bereikbaar voor vragen.'],
];
?>
<section class="section process" id="werkwijze" aria-labelledby="werkwijze-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="werkwijze-title">Zo werkt het</h2>
      <p>Van eerste bericht tot een website die online staat, in vier stappen. Je weet steeds waar je aan toe bent.</p>
    </div>
    <ol class="steps">
<?php foreach ($steps as $i => [$title, $text]): ?>
      <li class="step">
        <span class="step-num" aria-hidden="true"><?= $i + 1 ?></span>
        <h3><?= e($title) ?><?php if ($i === 1): ?> <span class="sticker">Gratis</span><?php endif; ?></h3>
        <p><?= e($text) ?></p>
      </li>
<?php endforeach; ?>
    </ol>
    <div class="process-cta">
      <a class="btn btn-primary btn-large" href="#contact">Start met stap 1</a>
    </div>
  </div>
</section>
