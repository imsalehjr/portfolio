<?php

declare(strict_types=1);

require dirname(__DIR__) . '/src/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Allow: POST');
    redirect('#contact');
}

start_session();

if (!Csrf::isValid()) {
    flash('contact_notice', 'Je sessie is verlopen. Je bericht is nog niet verstuurd: controleer het en probeer het opnieuw.');
    flash('contact_old', ContactForm::clean($_POST));
    redirect('#form-status');
}

$honeypot = $_POST['website'] ?? '';
if ((is_string($honeypot) && $honeypot !== '') || !TimeTrap::isHuman($_POST['form_ts'] ?? null)) {
    redirect('bedankt');
}

RateLimiter::purge();
$limit = Env::int('CONTACT_LIMIT_PER_HOUR', 5);
if (RateLimiter::tooMany('contact', $limit)) {
    flash('contact_notice', 'Je hebt al een paar berichten verstuurd. Probeer het over een uur opnieuw, of stuur me direct een e-mail.');
    flash('contact_old', ContactForm::clean($_POST));
    redirect('#form-status');
}

$data = ContactForm::clean($_POST);
$errors = ContactForm::validate($data);

if ($errors !== []) {
    flash('contact_errors', $errors);
    flash('contact_old', $data);
    redirect('#form-status');
}

RateLimiter::hit('contact');

if (!Mailer::sendContactRequest($data)) {
    flash('contact_notice', 'Je bericht kon niet worden verstuurd door een storing. Probeer het later opnieuw, of mail me direct.');
    flash('contact_old', $data);
    redirect('#form-status');
}

session_regenerate_id(true);
unset($_SESSION['csrf_token']);
$_SESSION['sent_name'] = $data['name'];
redirect('bedankt');
