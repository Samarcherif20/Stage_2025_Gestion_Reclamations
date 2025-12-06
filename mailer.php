<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . "/vendor/autoload.php";

$mail = new PHPMailer(true);

$mail->isSMTP();
$mail->SMTPAuth = true;

// SMTP Server Configuration
$mail->Host = "SMTP.gmail.com"; // Your SMTP server
$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
$mail->Port = 587; // Port for TLS

// Your Email Credentials
$mail->Username = "samar.cherif10@gmail.com"; // Your email address
$mail->Password = "vhgt glxg wxuk fxyp"; // Your email password or app-specific password

$mail->isHTML(true);

return $mail;

return $mail;