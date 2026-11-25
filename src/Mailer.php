<?php

declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

final class Mailer
{
    public static function sendContactRequest(array $data): bool
    {
        $isEmail = ContactForm::contactType($data['contact']) === 'email';
        $subject = 'Nieuwe aanvraag via je website: ' . $data['name'] . ($data['business'] !== '' ? ' (' . $data['business'] . ')' : '');

        $lines = [
            'Naam: ' . $data['name'],
            'Bedrijf: ' . ($data['business'] !== '' ? $data['business'] : '-'),
            ($isEmail ? 'E-mail: ' : 'Telefoon: ') . $data['contact'],
            'Verstuurd: ' . date('d-m-Y H:i'),
            'Taal van de site: ' . strtoupper(Lang::code()),
            '',
            $data['message'],
        ];

        try {
            $mail = new PHPMailer(true);
            $mail->CharSet = 'UTF-8';
            $mail->setFrom((string) Env::get('MAIL_FROM'), (string) Env::get('MAIL_FROM_NAME', 'Website'));
            $mail->addAddress((string) Env::get('MAIL_TO'));
            if ($isEmail) {
                $mail->addReplyTo($data['contact'], $data['name']);
            }
            $mail->Subject = $subject;
            $mail->isHTML(false);
            $mail->Body = implode("\n", $lines);

            if (Env::get('MAIL_DRIVER') === 'smtp') {
                $mail->isSMTP();
                $mail->Host = (string) Env::get('SMTP_HOST', '');
                $mail->Port = Env::int('SMTP_PORT', 587);
                $mail->SMTPAuth = true;
                $mail->Username = (string) Env::get('SMTP_USER', '');
                $mail->Password = (string) Env::get('SMTP_PASS', '');
                $mail->SMTPSecure = $mail->Port === 465 ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
                return $mail->send();
            }

            $mail->preSend();
            $file = BASE_PATH . '/storage/mail/' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.eml';
            return file_put_contents($file, $mail->getSentMIMEMessage()) !== false;
        } catch (Throwable $e) {
            error_log('Contact mail failed: ' . $e->getMessage());
            return false;
        }
    }
}
