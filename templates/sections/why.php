<?php
$reasons = [
    ['i-bolt', 'Snel', 'Je website laadt vlot, ook op een telefoon met slecht bereik. Bezoekers haken niet af voordat ze je zaak hebben gezien.'],
    ['i-shield', 'Veilig', 'Je formulieren zijn beschermd tegen spam en hackers, en de gegevens van je klanten blijven privé. Veiligheid zit er vanaf het begin in, niet achteraf.'],
    ['i-phone', 'Gemaakt voor de telefoon', 'De meeste klanten zoeken je op hun telefoon. Daar ontwerp ik eerst voor, en daarna voor de computer.'],
    ['i-chat', 'Persoonlijk contact', 'Geen callcenter of ticketsysteem. Je appt, mailt of belt gewoon met mij, in het Nederlands, Engels of Arabisch.'],
];
?>
<section class="section why" id="waarom" aria-labelledby="waarom-title">
  <div class="wrap">
    <div class="section-head">
      <h2 id="waarom-title">Waarom met mij werken</h2>
      <p>Een goede website moet vooral doen wat hij belooft: klanten opleveren, zonder zorgen voor jou.</p>
    </div>
    <ul class="reasons">
<?php foreach ($reasons as [$icon, $title, $text]): ?>
      <li class="reason">
        <svg class="reason-icon" aria-hidden="true"><use href="#<?= e($icon) ?>"></use></svg>
        <h3><?= e($title) ?></h3>
        <p><?= e($text) ?></p>
      </li>
<?php endforeach; ?>
    </ul>
  </div>
</section>
