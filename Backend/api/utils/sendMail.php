<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../vendor/phpmailer/src/Exception.php';
require '../../vendor/phpmailer/src/PHPMailer.php';
require '../../vendor/phpmailer/src/SMTP.php';

function sendTicketByEmail($toEmail, $pdfPath, $name) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'tonmail@gmail.com'; 
        $mail->Password = 'mot_de_passe_app'; 
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('tonmail@gmail.com', 'GTrain');
        $mail->addAddress($toEmail, $name);

        $mail->isHTML(true);
        $mail->Subject = 'Votre billet de train';
        $mail->Body    = "Bonjour <b>$name</b>,<br><br>Merci pour votre réservation. Votre billet est joint à cet email.<br><br>Bon voyage 🚄 !";
        $mail->addAttachment($pdfPath);

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Erreur Mailer: {$mail->ErrorInfo}");
        return false;
    }
}
