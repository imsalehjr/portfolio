<?php
$hobbies = ['Elke dag sporten', 'Basketbal en voetbal', 'UFC kijken', 'Gamen', 'Anime, met One Piece op één', 'Fashion en parfums'];
?>
<section class="section about" id="over" aria-labelledby="over-title">
  <div class="wrap about-grid">
    <figure class="about-photo<?= $site['photo'] === '' ? ' is-placeholder' : '' ?>">
<?php if ($site['photo'] !== ''): ?>
      <picture>
        <source type="image/avif" srcset="<?= e(url('assets/img/' . $site['photo'] . '-480.avif')) ?> 480w, <?= e(url('assets/img/' . $site['photo'] . '-640.avif')) ?> 640w" sizes="(min-width: 64em) 24rem, 18rem">
        <source type="image/webp" srcset="<?= e(url('assets/img/' . $site['photo'] . '-480.webp')) ?> 480w, <?= e(url('assets/img/' . $site['photo'] . '-640.webp')) ?> 640w" sizes="(min-width: 64em) 24rem, 18rem">
        <img src="<?= e(url('assets/img/' . $site['photo'] . '-640.webp')) ?>" alt="Saleh Ahmed" width="640" height="800" loading="lazy" decoding="async">
      </picture>
<?php else: ?>
      <span class="photo-initials" aria-hidden="true">SA</span>
<?php endif; ?>
      <figcaption class="photo-tag">Saleh<?= $site['city'] !== '' ? ', ' . e($site['city']) : '' ?></figcaption>
    </figure>
    <div class="about-body">
      <h2 id="over-title">Hoi, ik ben Saleh</h2>
      <p>Ik woon in <?= e($site['city']) ?>, vlak bij Eindhoven, en studeer HBO-ICT aan Fontys. Daarvoor heb ik de MBO-opleiding Software Developer afgerond.</p>
      <p>Websites bouwen begon voor mij als hobby: ik maakte ze voor mezelf, gewoon om te leren. Nu gebruik ik dat om ondernemers te helpen. Jij krijgt meer klanten via je website, zonder dat je je er zorgen over hoeft te maken.</p>
      <p>Je hebt bij mij één aanspreekpunt: mij. Ik leg alles uit in gewone taal, in het Nederlands, Engels of Arabisch.</p>
      <dl class="facts">
        <div><dt>Opleiding</dt><dd>HBO-ICT bij Fontys</dd></div>
        <div><dt>Achtergrond</dt><dd>MBO Software Developer</dd></div>
<?php if ($site['city'] !== ''): ?>
        <div><dt>Woonplaats</dt><dd><?= e($site['city']) ?> (<?= e($site['region']) ?>)</dd></div>
<?php endif; ?>
        <div><dt>Talen</dt><dd><?= e(implode(', ', $site['languages'])) ?></dd></div>
      </dl>
      <h3 class="hobbies-title">Als ik niet aan websites werk</h3>
      <ul class="hobbies">
<?php foreach ($hobbies as $hobby): ?>
        <li><?= e($hobby) ?></li>
<?php endforeach; ?>
      </ul>
      <p class="honest">Eerlijk is eerlijk: de drie projecten op deze pagina zijn demo’s voor verzonnen bedrijven. Ze werken wel echt, zodat je precies ziet wat je krijgt. Jouw zaak kan de eerste echte klant zijn.</p>
    </div>
  </div>
</section>
