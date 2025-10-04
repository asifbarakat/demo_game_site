<?php
require_once __DIR__ . '/config.php';

// Try to load PHPMailer via Composer if available
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    // If PHPMailer is installed elsewhere on your PC, update this require path accordingly
    // require 'C:/path/to/PHPMailer/src/PHPMailer.php';
    // require 'C:/path/to/PHPMailer/src/SMTP.php';
    // require 'C:/path/to/PHPMailer/src/Exception.php';
}

function mailer_send(string $toEmail, string $toName, string $subject, string $htmlBody, string $textBody = ''): bool {
    // If PHPMailer classes don't exist, fallback to PHP mail()
    if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
        $headers = "MIME-Version: 1.0\r\n" .
                   "Content-type:text/html;charset=UTF-8\r\n" .
                   'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM_EMAIL . ">\r\n";
        return mail($toEmail, $subject, $htmlBody, $headers);
    }

    try {
        $class = 'PHPMailer\\PHPMailer\\PHPMailer';
        $mail = new $class(true);
        // Use SMTP if configured
        if (!empty(SMTP_HOST)) {
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = SMTP_AUTH;
            $mail->Username = SMTP_USERNAME;
            $mail->Password = SMTP_PASSWORD;
            if (strtolower((string)SMTP_ENCRYPTION) === 'ssl') {
                $mail->SMTPSecure = 'ssl';
                $mail->Port = (int)SMTP_PORT ?: 465;
            } elseif (strtolower((string)SMTP_ENCRYPTION) === 'tls') {
                $mail->SMTPSecure = 'tls';
                $mail->Port = (int)SMTP_PORT ?: 587;
            } else {
                $mail->Port = (int)SMTP_PORT ?: 25;
            }
        }

        $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
        $mail->addAddress($toEmail, $toName);
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        $mail->AltBody = $textBody ?: strip_tags($htmlBody);

        return $mail->send();
    } catch (\Throwable $e) {
        error_log('Mailer error: ' . $e->getMessage());
        return false;
    }
}
