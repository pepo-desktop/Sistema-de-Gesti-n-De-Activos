<?php
session_start();
require_once __DIR__ . '/db.php';

$mensaje = '';
$toastColor = '';

if (!isset($_SESSION['temp_user'])) {
  header("Location: login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $user_otp = trim($_POST['otp'] ?? '');
  $user_id = $_SESSION['temp_user']['id'];

  if (empty($user_otp)) {
    $mensaje = "Por favor, ingrese el código OTP.";
    $toastColor = "#dc3545";
  } elseif (!preg_match('/^\d{6}$/', $user_otp)) {
    $mensaje = "El código OTP debe tener exactamente 6 dígitos.";
    $toastColor = "#dc3545";
  } else {
    try {
      $pdo = connectDB();

      $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND otp = ?");
      $stmt->execute([$user_id, $user_otp]);
      $user = $stmt->fetch();

      if ($user) {
        $otp_expiry = strtotime($user['otp_expiracion']);
        if ($otp_expiry >= time()) {
          $_SESSION['user_id'] = $user['id'];
          $_SESSION['user_name'] = $user['nombre'] . ' ' . $user['apellido'];
          $_SESSION['user_email'] = $user['correo'];

          // Clear OTP from database
          $clearStmt = $pdo->prepare("UPDATE usuarios SET otp = NULL, otp_expiracion = NULL WHERE id = ?");
          $clearStmt->execute([$user_id]);

          unset($_SESSION['temp_user']);
          header("Location: dashboard.php");
          exit();
        } else {
          $mensaje = "El código OTP ha expirado. Por favor, solicite uno nuevo.";
          $toastColor = "#ffc107";

          // Clear expired OTP
          $clearStmt = $pdo->prepare("UPDATE usuarios SET otp = NULL, otp_expiracion = NULL WHERE id = ?");
          $clearStmt->execute([$user_id]);
        }
      } else {
        $mensaje = "Código OTP inválido. Por favor, verifique e intente nuevamente.";
        $toastColor = "#dc3545";
      }
    } catch (Exception $e) {
      $mensaje = "Error del servidor. Por favor, intente más tarde.";
      $toastColor = "#dc3545";
    }
  }
}
?>
