<?php
$img = static function (string $name, array $widths, string $sizes, string $alt, int $w, int $h): string {
    $set = static fn (string $ext): string => implode(', ', array_map(static fn (int $x): string => url('assets/img/' . $name . '-' . $x . '.' . $ext) . ' ' . $x . 'w', $widths));
    return '<picture>'
        . '<source type="image/avif" srcset="' . e($set('avif')) . '" sizes="' . e($sizes) . '">'
        . '<source type="image/webp" srcset="' . e($set('webp')) . '" sizes="' . e($sizes) . '">'
        . '<img src="' . e(url('assets/img/' . $name . '-' . max($widths) . '.webp')) . '" alt="' . e($alt) . '" width="' . $w . '" height="' . $h . '" loading="lazy" decoding="async">'
        . '</picture>';
};
$facts = tl('about.facts');
?>
<section class="section about" id="over" aria-labelledby="over-title">
  <div class="wrap about-grid">
    <div class="about-photos" role="group" aria-label="<?= e(t('about.photos')) ?>">
      <figure class="about-photo">
        <?= $img($site['photo'], [480, 640], '(min-width: 64em) 22rem, 70vw', t('about.photo_main'), 640, 800) ?>
        <figcaption class="photo-tag"><?= e(t('about.tag_main', ['city' => $site['city']])) ?></figcaption>
      </figure>
      <figure class="polaroid polaroid-style">
        <?= $img('saleh-style', [240, 400], '(min-width: 64em) 10rem, 38vw', t('about.photo_style'), 400, 500) ?>
        <figcaption><?= e(t('about.tag_style')) ?></figcaption>
      </figure>
      <figure class="polaroid polaroid-perfume">
        <?= $img('saleh-perfume', [240, 400], '(min-width: 64em) 9rem, 32vw', t('about.photo_perfume'), 400, 500) ?>
        <figcaption><?= e(t('about.tag_perfume')) ?></figcaption>
      </figure>
    </div>
    <div class="about-body">
      <h2 id="over-title"><?= e(t('about.title')) ?></h2>
      <p><?= e(t('about.p1', ['city' => $site['city']])) ?></p>
      <p><?= e(t('about.p2')) ?></p>
      <p><?= e(t('about.p3')) ?></p>
      <dl class="facts">
<?php foreach ($facts as [$label, $value]): ?>
        <div><dt><?= e($label) ?></dt><dd><?= e(str_replace('{city}', $site['city'], $value)) ?></dd></div>
<?php endforeach; ?>
      </dl>
      <h3 class="hobbies-title"><?= e(t('about.hobbies_title')) ?></h3>
      <ul class="hobbies">
<?php foreach (tl('about.hobbies') as $hobby): ?>
        <li><?= e($hobby) ?></li>
<?php endforeach; ?>
      </ul>
      <p class="honest"><?= e(t('about.honest')) ?></p>
    </div>
  </div>
</section>
