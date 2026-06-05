<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Mantener para depuración
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';  // Corregir el host (sin punto al final)
    $mail->SMTPAuth = true;
    $mail->Username = 'antoni73636490@gmail.com'; // Tu correo
    $mail->Password = 'ardb zuej duop kmgg';  // Tu contraseña o la contraseña de aplicación
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom('antoni73636490@gmail.com', 'COMERCIO');
    $mail->addAddress('anthony.valencia@autonomadeica.edu.pe', 'MYJALAJA');

    $mail->isHTML(true);
    $mail->Subject = 'Pruebaaaaaaaaaaaaaa';
    $mail->Body = 'Hola, <br/>Esta es una prueba de <b>MYJAL</b>';
    $mail->send();

    echo 'Correo enviado';
} catch (Exception $e) {
    echo 'Error al enviar el correo: ' . $mail->ErrorInfo;
}
