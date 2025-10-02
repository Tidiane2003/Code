<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/PHPMailer/PHPMailer.php';
require __DIR__ . '/lib/PHPMailer/SMTP.php';
require __DIR__ . '/lib/PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = SMTP_HOST;
    $mail->SMTPAuth   = true;
    $mail->Username   = SMTP_USER;
    $mail->Password   = SMTP_PASS;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port       = SMTP_PORT;

    $mail->setFrom(SMTP_USER, SITE_NAME);
    $mail->addAddress(SMTP_USER); // envoie à toi-même

    $mail->isHTML(true);
    $mail->Subject = "Test PHPMailer - ESMB AUTOMOBILE";
    $mail->Body    = "<h1>Succès !</h1><p>Ton serveur SMTP est bien configuré.</p>";

    $mail->send();
    echo "✅ Message de test envoyé avec succès à " . SMTP_USER;
} catch (Exception $e) {
    echo "❌ Erreur d'envoi : {$mail->ErrorInfo}";
}
