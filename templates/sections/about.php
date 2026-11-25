<section class="section about" id="over" aria-labelledby="over-title">
  <div class="wrap about-grid">
    <figure class="about-photo<?= $site['photo'] === '' ? ' is-placeholder' : '' ?>">
<?php if ($site['photo'] !== ''): ?>
      <picture>
        <source type="image/avif" srcset="<?= e(url('assets/img/' . $site['photo'] . '-480.avif')) ?> 480w, <?= e(url('assets/img/' . $site['photo'] . '-960.avif')) ?> 960w" sizes="(min-width: 64em) 24rem, 80vw">
        <source type="image/webp" srcset="<?= e(url('assets/img/' . $site['photo'] . '-480.webp')) ?> 480w, <?= e(url('assets/img/' . $site['photo'] . '-960.webp')) ?> 960w" sizes="(min-width: 64em) 24rem, 80vw">
        <img src="<?= e(url('assets/img/' . $site['photo'] . '-960.webp')) ?>" alt="Saleh Ahmed" width="960" height="1200" loading="lazy" decoding="async">
      </picture>
<?php else: ?>
      <span class="photo-initials" aria-hidden="true">SA</span>
<?php endif; ?>
    </figure>
    <div class="about-body">
      <h2 id="over-title">Hoi, ik ben Saleh</h2>
      <p>Ik studeer HBO-ICT aan Fontys, met cybersecurity en AI als richting. Daarvoor heb ik de MBO-opleiding Software Developer afgerond. Naast mijn studie bouw ik websites voor ondernemers die een goede website willen, zonder gedoe en zonder vakjargon.</p>
      <p>Je hebt bij mij één aanspreekpunt: mij. Ik leg uit wat ik doe in gewone taal en denk mee over wat jouw zaak echt nodig heeft.</p>
      <dl class="facts">
        <div><dt>Opleiding</dt><dd>HBO-ICT bij Fontys (cybersecurity en AI)</dd></div>
        <div><dt>Achtergrond</dt><dd>MBO Software Developer</dd></div>
<?php if ($site['city'] !== ''): ?>
        <div><dt>Gevestigd in</dt><dd><?= e($site['city']) ?></dd></div>
<?php endif; ?>
      </dl>
      <p class="honest">Eerlijk is eerlijk: de drie projecten op deze pagina zijn demo’s voor verzonnen bedrijven. Ze werken wel echt, zodat je precies ziet wat je krijgt. Jouw zaak kan de eerste echte klant zijn.</p>
    </div>
  </div>
</section>
