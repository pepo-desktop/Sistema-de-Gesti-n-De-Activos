<?php
session_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/email_helper.php';


$mensaje = '';
$toastColor = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $correo = trim($_POST['correo'] ?? '');
  $contraseña = $_POST['contraseña'] ?? '';

  if (empty($correo) || empty($contraseña)) {
    $mensaje = "Por favor, complete todos los campos.";
    $toastColor = "#dc3545";
  } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $mensaje = "Correo electrónico no válido.";
    $toastColor = "#dc3545";
  } else {
    try {
      $pdo = connectDB();

      $stmt = $pdo->prepare("SELECT id, nombre, apellido, correo, contraseña FROM usuarios WHERE correo = ?");
      $stmt->execute([$correo]);
      $usuario = $stmt->fetch();

      if ($usuario && password_verify($contraseña, $usuario['contraseña'])) {
        // Generar OTP
        $otp = sprintf("%06d", mt_rand(0, 999999));
        $otp_expiracion = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        // Guardar OTP en la base de datos
        $updateStmt = $pdo->prepare("UPDATE usuarios SET otp = ?, otp_expiracion = ? WHERE id = ?");
        $updateStmt->execute([$otp, $otp_expiracion, $usuario['id']]);

        // Guardar datos temporales en sesión
        $_SESSION['temp_user'] = [
          'id' => $usuario['id'],
          'nombre' => $usuario['nombre'],
          'apellido' => $usuario['apellido'],
          'correo' => $usuario['correo'],
          'otp' => $otp
        ];
        $_SESSION['user_id'] = $usuario['id'];


        // Enviar email con OTP
        $nombreCompleto = $usuario['nombre'] . ' ' . $usuario['apellido'];
        if (enviarOTP($correo, $otp, $nombreCompleto)) {
          header('Location: ../public/otp_verification.php');
          exit();
        } else {
          $mensaje = "Error al enviar el código de verificación. Por favor, intente más tarde.";
          $toastColor = "#dc3545";
        }
      } else {
        $mensaje = "Correo o contraseña incorrectos.";
        $toastColor = "#dc3545";
      }
    } catch (Exception $e) {
      $mensaje = "Error del servidor. Por favor, intente más tarde.";
      $toastColor = "#dc3545";
    }
  }
}



