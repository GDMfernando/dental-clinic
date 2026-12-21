<?php
require_once __DIR__ . '/../lib/PHPMailer/Exception.php';
require_once __DIR__ . '/../lib/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../lib/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;

function sendMail(string $to, string $subject, string $htmlBody, ?string $pdfData = null, string $pdfName = 'report.pdf'): bool
{
    $file = __DIR__ . '/mail.php';
    $config = is_file($file) ? require $file : ['transport' => 'log'];

    // Log mode: write the email to a file instead of sending it
    if (($config['transport'] ?? 'log') !== 'smtp') {
        $entry = '[' . date('Y-m-d H:i:s') . "] TO: $to\nSUBJECT: $subject\n"
               . strip_tags($htmlBody) . "\n" . str_repeat('-', 40) . "\n";
        return file_put_contents(__DIR__ . '/../storage/mail.log', $entry, FILE_APPEND) !== false;
    }

    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $config['host'];
        $mail->Port       = $config['port'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['username'];
        $mail->Password   = $config['password'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Timeout    = 10;
        $mail->CharSet    = 'UTF-8';
        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($to);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = strip_tags($htmlBody);
        if ($pdfData !== null) {
    $mail->addStringAttachment($pdfData, $pdfName, 'base64', 'application/pdf');
}
        $mail->send();
        return true;
    } catch (Throwable $e) {
        error_log('Mail to ' . $to . ' failed: ' . $e->getMessage());
        return false;   // a mail problem must never stop a booking
    }
}