<?php
require_once __DIR__ . '/config.php';
// Simple contact handler (uses same PHPMailer fallback)
$nom = htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES);
$email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES);
$message = htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES);

$to = MAIL_TO;
$subject = 'Contact depuis le site ESMB AUTOMOBILE';
$body = "Nom: $nom\nEmail: $email\nMessage: $message";

$usePHPMailer = false;
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
    $usePHPMailer = true;
}

if ($usePHPMailer) {
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        if (defined('SMTP_HOST') && SMTP_HOST) {
            $mail->isSMTP();
            $mail->Host = SMTP_HOST;
            $mail->SMTPAuth = true;
            $mail->Username = SMTP_USER;
            $mail->Password = SMTP_PASS;
            $mail->SMTPSecure = SMTP_SECURE;
            $mail->Port = SMTP_PORT;
        }
        $mail->setFrom(SMTP_FROM, SMTP_FROM_NAME);
        $mail->addAddress($to);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) $mail->addReplyTo($email);
        $mail->Subject = $subject;
        $mail->Body = nl2br($body);
        $mail->AltBody = $body;
        $mail->send();
        echo 'success';
        exit;
    } catch (Exception $e) {
        error_log('PHPMailer contact erreur: ' . $e->getMessage());
    }
}

$headers = "From: " . SMTP_FROM . "\r\nReply-To: " . $email . "\r\nContent-Type: text/plain; charset=UTF-8\r\n";
@mail($to, $subject, $body, $headers);
echo 'success';
