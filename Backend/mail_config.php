<?php
use PHPMailer\PHPMailer\PHPMailer;

return [
  // ===== SMTP (Gmail) =====
  'smtp_host'   => 'smtp.gmail.com',


  // Choix 2 (alternative) : STARTTLS (port 587)
  'smtp_port'   => 587,
  'smtp_secure' => PHPMailer::ENCRYPTION_STARTTLS,

  // Identifiants Gmail (adresse = celle qui a le mot de passe d’application)
  'smtp_user'   => 'clarckango@gmail.com',
  'smtp_pass'   => 'sdohcxidboclnksm',   // mot de passe d’application 16 caractères

  // From / Reply-To (doivent correspondre à smtp_user pour Gmail)
  'from_email'  => 'clarckango@gmail.com',
  'from_name'   => 'TRAIN - Billetterie',
  'reply_to'    => 'clarckango@gmail.com',

  // Destinataire test
  'test_recipient'      => 'clarckango@gmail.com',
  'test_recipient_name' => 'Moi (Test)',

  // Corps/Sujet (simples pour éviter "data not accepted")
  'subject'   => 'Test envoi - PHPMailer via Gmail',
  'body_html' => '<p>Message de test (HTML simple).</p>',
  'body_text' => 'Message de test (texte).',

  // Pièce jointe de test optionnelle (ex: 'tickets/billet_demo.pdf')
  'test_attachment' => '',

  // ===== Options d’environnement/de debug =====
  'force_ipv4'        => true,   // utile en CLI Windows si IPv6 pose souci
  'disable_ssl_verify'=> false,  // mettre true seulement en local si problème de certificats
  'smtp_debug'        => 0,      // 0 (off), 2 (verbose)

  // Langue/encodage
  'charset' => 'UTF-8',
  'lang'    => 'fr',
];
