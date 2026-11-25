<?php
$services = [
    ['i-site', 'Een website die bij je zaak past', 'Ontworpen voor jouw bedrijf, niet uit een standaard template. Werkt goed op telefoon, tablet en computer.'],
    ['i-calendar', 'Online afspraken', 'Klanten plannen zelf een afspraak, ook ’s avonds en in het weekend. Jij ziet alles in één overzicht.'],
    ['i-form', 'Offerte- en contactformulieren', 'Aanvragen komen compleet binnen, met foto’s als dat handig is. Geen eindeloos heen-en-weer bellen meer.'],
    ['i-sliders', 'Zelf aanpassen, zonder gedoe', 'Prijzen, foto’s en openingstijden pas je zelf aan in een eenvoudig beheerpaneel. Daar heb je geen technische kennis voor nodig.'],
    ['i-globe', 'Hulp met domein en hosting', 'Ik help je aan een eigen webadres en een betrouwbare plek voor je website, en regel de technische kant.'],
    ['i-wrench', 'Onderhoud en kleine aanpassingen', 'Updates, back-ups en een nieuwe foto of tekst. Je hoeft er zelf niet naar om te kijken.'],
];
?>
<section class="section services" id="diensten" aria-labelledby="diensten-title">
  <div class="wrap services-grid">
    <div class="services-intro">
      <h2 id="diensten-title">Wat je van me krijgt</h2>
      <p>Alles wat je nodig hebt om online gevonden te worden en klanten binnen te halen. Jij kiest wat bij je zaak past, ik regel de rest.</p>
      <a class="btn btn-primary" href="#contact">Vraag een gratis voorstel aan</a>
    </div>
    <ul class="service-list">
<?php foreach ($services as [$icon, $title, $text]): ?>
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
