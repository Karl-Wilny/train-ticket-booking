<?php
// Backend/test_mail.php
// Envoi de mail via PHPMailer en lisant mail_config.php (Option B)

error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/lib/PHPMailer/src/Exception.php';
require __DIR__ . '/lib/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/lib/PHPMailer/src/SMTP.php';

$configFile = __DIR__ . '/mail_config.php';
if (!file_exists($configFile)) {
    echo "❌ Fichier de configuration introuvable : $configFile\n";
    exit(1);
}
$config = require $configFile;

// Vérifications minimales
$required = ['smtp_host','smtp_port','smtp_secure','smtp_user','smtp_pass','from_email','from_name'];
foreach ($required as $k) {
    if (!isset($config[$k]) || $config[$k] === '') {
        echo "❌ Clé manquante dans mail_config.php : $k\n";
        exit(1);
    }
}

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();

    // Option : forcer IPv4 si demandé (souvent utile en CLI Windows)
    if (!empty($config['force_ipv4'])) {
        $ip = gethostbyname($config['smtp_host']);
        $mail->Host = filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) ? $ip : $config['smtp_host'];
    } else {
        $mail->Host = $config['smtp_host'];
    }

    $mail->SMTPAuth = true;
    $mail->Username = $config['smtp_user'];   // doit = From pour Gmail
    $mail->Password = $config['smtp_pass'];

    $mail->SMTPSecure = $config['smtp_secure']; // PHPMailer::ENCRYPTION_SMTPS ou ENCRYPTION_STARTTLS
    $mail->Port       = $config['smtp_port'];   // 465 pour SMTPS, 587 pour STARTTLS

    // Encodage / langue
    $mail->CharSet  = $config['charset'] ?? 'UTF-8';
    $mail->Encoding = 'base64';
    $mail->setLanguage($config['lang'] ?? 'fr');

    // Debug (2 = transcript complet)
    $mail->SMTPDebug = (int)($config['smtp_debug'] ?? 0);

    // Contournement SSL local éventuel (éviter en prod)
    if (!empty($config['disable_ssl_verify'])) {
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];
    }

    // From/Return-Path/Reply-To
    $from = $config['from_email'];
    $fromName = $config['from_name'];
    $mail->setFrom($from, $fromName);
    $mail->Sender = $from; // Return-Path
    $mail->addReplyTo($config['reply_to'] ?: $from, $fromName);

    // Destinataire de test
    $to = $config['test_recipient'] ?: $from;
    $toName = $config['test_recipient_name'] ?? 'Destinataire Test';
    $mail->addAddress($to, $toName);

    // Sujet/Corps (HTML simple)
    $mail->isHTML(true);
    $mail->Subject = $config['subject'] ?? 'Test envoi - PHPMailer via Gmail';
    $mail->Body    = $config['body_html'] ?? '<p>Message de test (HTML simple).</p>';
    $mail->AltBody = $config['body_text'] ?? 'Message de test (texte).';

    // Pièce jointe de test si fournie
    if (!empty($config['test_attachment'])) {
        $attPath = __DIR__ . '/' . ltrim($config['test_attachment'], '/\\');
        if (is_file($attPath)) {
            $mail->addAttachment($attPath, basename($attPath));
        }
    }

    $mail->send();
    echo "✅ Message envoyé avec succès à $to\n";
} catch (Exception $e) {
    echo "❌ Échec de l’envoi : {$mail->ErrorInfo}\n";
    if (!empty($config['smtp_debug'])) {
        echo "Exception: " . $e->getMessage() . "\n";
    }
}
