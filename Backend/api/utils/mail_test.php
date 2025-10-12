<?php
require 'vendor/phpmailer/src/Exception.php';
require 'vendor/phpmailer/src/PHPMailer.php';
require 'vendor/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Debug pour voir les détails
    $mail->SMTPDebug = 2; 
    $mail->Debugoutput = 'html';

    // Config Gmail
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'clarckango@gmail.com';        
    $mail->Password = 'jfcxvlbwijwrsqdm'; 
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    // Expéditeur / Destinataire
    $mail->setFrom('clarckango@gmail.com', 'GTrain');
    $mail->addAddress('clarckango@gmail.com'); // test en s'envoyant à soi-même

    // Contenu du mail
    $mail->isHTML(true);
    $mail->Subject = 'Test PHPMailer';
    $mail->Body    = 'Ceci est un test d’envoi avec PHPMailer 🚄 (via SSL 465)';

    $mail->send();
    echo '✅ Mail envoyé avec succès !';
} catch (Exception $e) {
    echo "❌ Erreur lors de l’envoi : {$mail->ErrorInfo}";
}
