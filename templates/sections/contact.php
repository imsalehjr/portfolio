<?php
$old = array_merge(array_fill_keys(ContactForm::FIELDS, ''), is_array($old) ? $old : []);
$errors = is_array($errors) ? $errors : [];
$invalid = static fn (string $f): string => isset($errors[$f]) ? ' aria-invalid="true" aria-describedby="' . $f . '-error"' : '';
$error = static fn (string $f): string => isset($errors[$f]) ? '<p class="field-error" id="' . $f . '-error">' . e(t('contact.errors.' . $errors[$f])) . '</p>' : '';
$time = t('response_time');
?>
<section class="section contact" id="contact" aria-labelledby="contact-title">
  <div class="wrap contact-grid">
    <div class="contact-intro">
      <h2 id="contact-title"><?= e(t('contact.title')) ?></h2>
      <p><?= e(t('contact.intro', ['time' => $time])) ?></p>
      <ul class="contact-direct">
<?php if ($site['whatsapp'] !== ''): ?>
        <li><a class="direct-link" href="<?= e(whatsapp_url($site)) ?>" rel="noopener" data-umami-event="whatsapp-click"><svg class="icon" aria-hidden="true"><use href="#i-whatsapp"></use></svg><span><strong><?= e(t('contact.whatsapp')) ?></strong><?= e($site['phone_display']) ?></span></a></li>
<?php endif; ?>
        <li><a class="direct-link" href="mailto:<?= e($site['email']) ?>" data-umami-event="email-click"><svg class="icon" aria-hidden="true"><use href="#i-mail"></use></svg><span><strong><?= e(t('contact.email')) ?></strong><?= e($site['email']) ?></span></a></li>
      </ul>
    </div>

    <form class="contact-form" action="<?= e(url('contact.php')) ?>" method="post" novalidate data-contact-form
      data-msg-name="<?= e(t('contact.errors.name_required')) ?>" data-msg-contact="<?= e(t('contact.errors.contact_required')) ?>" data-msg-contact-invalid="<?= e(t('contact.errors.contact_invalid')) ?>" data-msg-message="<?= e(t('contact.errors.message_short')) ?>" data-msg-sending="<?= e(t('contact.sending')) ?>">
<?php if ($notice): ?>
      <div class="form-notice" id="form-status" role="alert" tabindex="-1" data-error-summary><?= e(t('contact.notices.' . $notice)) ?></div>
<?php elseif ($errors !== []): ?>
      <div class="form-notice" id="form-status" role="alert" tabindex="-1" data-error-summary><?= e(t('contact.not_sent')) ?></div>
<?php endif; ?>
      <input type="hidden" name="lang" value="<?= e(Lang::code()) ?>">
      <?= Csrf::field() ?>
      <?= TimeTrap::field() ?>
      <div class="hp" aria-hidden="true">
        <label for="website"><?= e(t('contact.honeypot')) ?></label>
        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
      </div>

      <div class="field">
        <label for="name"><?= e(t('contact.name')) ?></label>
        <input type="text" id="name" name="name" autocomplete="name" required minlength="2" maxlength="80" value="<?= e($old['name']) ?>"<?= $invalid('name') ?>>
        <?= $error('name') ?>
      </div>
      <div class="field">
        <label for="business"><?= e(t('contact.business')) ?> <span class="optional"><?= e(t('contact.optional')) ?></span></label>
        <input type="text" id="business" name="business" autocomplete="organization" maxlength="100" value="<?= e($old['business']) ?>"<?= $invalid('business') ?>>
        <?= $error('business') ?>
      </div>
      <div class="field">
        <label for="contact-way"><?= e(t('contact.contact')) ?></label>
        <input type="text" id="contact-way" name="contact" autocomplete="email" inputmode="email" required maxlength="254" value="<?= e($old['contact']) ?>"<?= $invalid('contact') ?>>
        <?= $error('contact') ?>
      </div>
      <div class="field">
        <label for="message"><?= e(t('contact.message')) ?></label>
        <textarea id="message" name="message" rows="5" required minlength="10" maxlength="2000" aria-describedby="message-hint<?= isset($errors['message']) ? ' message-error' : '' ?>"<?= isset($errors['message']) ? ' aria-invalid="true"' : '' ?>><?= e($old['message']) ?></textarea>
        <p class="field-hint" id="message-hint"><?= e(t('contact.hint')) ?></p>
        <?= $error('message') ?>
      </div>
      <button class="btn btn-primary btn-large btn-block" type="submit"><?= e(t('contact.submit')) ?></button>
      <p class="form-privacy"><?= str_replace('{link}', '<a href="' . e(lurl('privacy')) . '">' . e(t('contact.privacy_link')) . '</a>', e(t('contact.privacy'))) ?></p>
    </form>
  </div>
</section>
