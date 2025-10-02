<?php
// devis.php - réception des demandes de devis, envoi par PHPMailer (SMTP) si configuré.
require_once __DIR__ . '/config.php';

// Create uploads dir
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

// Helper to save uploaded files
function saveUploaded($fileField) {
    global $uploadDir;
    if (isset($_FILES[$fileField]) && $_FILES[$fileField]['error'] === UPLOAD_ERR_OK) {
        $name = basename($_FILES[$fileField]['name']);
        $target = $uploadDir . '/' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/','_', $name);
        if (move_uploaded_file($_FILES[$fileField]['tmp_name'], $target)) {
            return $target;
        }
    }
    return false;
}

$savedPdf = saveUploaded('devisPdf');
$savedFile = saveUploaded('fichier');

$nom = htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES);
$email = htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES);
$tel = htmlspecialchars($_POST['tel'] ?? '', ENT_QUOTES);
$service = htmlspecialchars($_POST['service'] ?? '', ENT_QUOTES);
$description = htmlspecialchars($_POST['description'] ?? '', ENT_QUOTES);

$to = MAIL_TO;
$subject = 'Nouvelle demande de devis ESMB AUTOMOBILE';
$message = "Nom: $nom\nEmail: $email\nTel: $tel\nService: $service\nDescription: $description\nPDF joint: " . ($savedPdf ? 'oui' : 'non') . "\nFichier joint: " . ($savedFile ? 'oui' : 'non');

// Try to use PHPMailer if installed via Composer
$usePHPMailer = false;
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require __DIR__ . '/vendor/autoload.php';
    $usePHPMailer = true;
}

if ($usePHPMailer) {
    // PHPMailer is available
    try {
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
        // SMTP configuration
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
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $mail->addReplyTo($email);
        }
        $mail->Subject = $subject;
        $mail->isHTML(true);
        $body = nl2br(htmlspecialchars($message, ENT_QUOTES));
        $mail->Body = '<h3>Nouvelle demande de devis</h3><p>' . $body . '</p>';

        if ($savedPdf) $mail->addAttachment($savedPdf);
        if ($savedFile) $mail->addAttachment($savedFile);

        $mail->send();
        echo 'success';
        exit;
    } catch (Exception $e) {
        error_log('PHPMailer erreur: ' . $mail->ErrorInfo);
        // fallback to mail()
    }
}

// Fallback using PHP mail() (may not work on many hosts)
$headers = "From: " . SMTP_FROM . "\r\nReply-To: " . $email . "\r\nContent-Type: text/plain; charset=UTF-8\r\n";
@mail($to, $subject, $message, $headers);

echo 'success';
