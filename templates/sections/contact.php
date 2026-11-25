<?php
$old = array_merge(array_fill_keys(ContactForm::FIELDS, ''), is_array($old) ? $old : []);
$errors = is_array($errors) ? $errors : [];
$invalid = static fn (string $f): string => isset($errors[$f]) ? ' aria-invalid="true" aria-describedby="' . $f . '-error"' : '';
$error = static fn (string $f): string => isset($errors[$f]) ? '<p class="field-error" id="' . $f . '-error">' . e($errors[$f]) . '</p>' : '';
?>
<section class="section contact" id="contact" aria-labelledby="contact-title">
  <div class="wrap contact-grid">
    <div class="contact-intro">
      <h2 id="contact-title">Vertel me over je zaak</h2>
      <p>Je krijgt een gratis voorstel, zonder verplichtingen. Je hoort <?= e($site['response_time']) ?> van me. Liever even appen? Dat mag natuurlijk ook.</p>
      <ul class="contact-direct">
<?php if ($site['whatsapp'] !== ''): ?>
        <li><a class="direct-link" href="<?= e(whatsapp_url($site)) ?>" rel="noopener"><svg class="icon" aria-hidden="true"><use href="#i-whatsapp"></use></svg><span><strong>WhatsApp, het snelst</strong><?= e($site['phone_display']) ?></span></a></li>
<?php endif; ?>
        <li><a class="direct-link" href="mailto:<?= e($site['email']) ?>"><svg class="icon" aria-hidden="true"><use href="#i-mail"></use></svg><span><strong>E-mail</strong><?= e($site['email']) ?></span></a></li>
      </ul>
    </div>

    <form class="contact-form" action="<?= e(url('contact.php')) ?>" method="post" novalidate data-contact-form>
<?php if ($notice): ?>
      <div class="form-notice" id="form-status" role="alert" tabindex="-1" data-error-summary><?= e($notice) ?></div>
<?php elseif ($errors !== []): ?>
      <div class="form-notice" id="form-status" role="alert" tabindex="-1" data-error-summary>Je bericht is nog niet verstuurd. Controleer de velden hieronder.</div>
<?php endif; ?>
      <?= Csrf::field() ?>
      <?= TimeTrap::field() ?>
      <div class="hp" aria-hidden="true">
        <label for="website">Laat dit veld leeg</label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
      </div>

      <div class="field">
        <label for="name">Je naam</label>
        <input type="text" id="name" name="name" autocomplete="name" required minlength="2" maxlength="80" value="<?= e($old['name']) ?>"<?= $invalid('name') ?>>
        <?= $error('name') ?>
      </div>
      <div class="field">
        <label for="business">Naam van je bedrijf <span class="optional">(optioneel)</span></label>
        <input type="text" id="business" name="business" autocomplete="organization" maxlength="100" value="<?= e($old['business']) ?>"<?= $invalid('business') ?>>
        <?= $error('business') ?>
      </div>
      <div class="field">
        <label for="contact-way">E-mailadres of telefoonnummer</label>
        <input type="text" id="contact-way" name="contact" autocomplete="email" inputmode="email" required maxlength="254" value="<?= e($old['contact']) ?>"<?= $invalid('contact') ?>>
        <?= $error('contact') ?>
      </div>
      <div class="field">
        <label for="message">Waar kan ik je mee helpen?</label>
        <textarea id="message" name="message" rows="5" required minlength="10" maxlength="2000" aria-describedby="message-hint<?= isset($errors['message']) ? ' message-error' : '' ?>"<?= isset($errors['message']) ? ' aria-invalid="true"' : '' ?>><?= e($old['message']) ?></textarea>
        <p class="field-hint" id="message-hint">Bijvoorbeeld: wat voor zaak je hebt en wat de website moet kunnen.</p>
        <?= $error('message') ?>
      </div>
      <button class="btn btn-primary btn-large btn-block" type="submit">Verstuur mijn aanvraag</button>
      <p class="form-privacy">Ik gebruik je gegevens alleen om op je aanvraag te reageren. Lees de <a href="<?= e(url('privacy')) ?>">privacyverklaring</a>.</p>
    </form>
  </div>
</section>
