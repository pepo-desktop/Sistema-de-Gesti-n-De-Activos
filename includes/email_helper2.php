<?php
require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';
require_once __DIR__ . '/../PHPMailer/Exception.php';
require_once __DIR__ . '/email_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function enviarOTP($email, $otp, $nombre)
{
  $mail = new PHPMailer(true);

  try {
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port = SMTP_PORT;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom(FROM_EMAIL, FROM_NAME);
    $mail->addAddress($email, $nombre);

    $mail->isHTML(true);
    $mail->Subject = 'Código de Recuperación - ActiTech';
// codigo de recuperacion de contraseña
    $mail->Body = "
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto;'>
            <div style='background-color: #007bff; color: white; padding: 20px; text-align: center;'>
                <h2>ActiTech - Verificación de Dos Pasos</h2>
            </div>
            <div style='padding: 20px; background-color: #f8f9fa;'>
                <p>Hola <strong>$nombre</strong>,</p>
                <p>Has solicitado una recuperacion de tu cuenta en ActiTech. Para completar el proceso, utiliza el siguiente código de verificación:</p>
                <div style='background-color: white; border: 2px solid #007bff; border-radius: 10px; padding: 20px; text-align: center; margin: 20px 0;'>
                    <h1 style='color: #007bff; font-size: 2.5em; letter-spacing: 0.2em; margin: 0;'>$otp</h1>
                </div>
                <p><strong>Este código expirará en 10 minutos.</strong></p>
                <p>Si no solicitaste este código, puedes ignorar este mensaje.</p>
                <hr style='margin: 20px 0;'>
                <p style='font-size: 0.9em; color: #6c757d;'>No respondas a este correo.</p>

                <p style='font-size: 0.9em; color: #6c757d;'>Copyright &copy; SENA | 2025 Group Zapote.</p>
            </div>
        </div>";

    $mail->send();
    return true;
  } catch (Exception $e) {
    error_log("Error enviando email: " . $mail->ErrorInfo);
    return false;
  }
}
