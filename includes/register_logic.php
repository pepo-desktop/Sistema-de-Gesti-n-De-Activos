<?php
require_once __DIR__ . '/db.php';

$mensaje = '';
$toastColor = '';
$registroExitoso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nombre = trim($_POST['nombre'] ?? '');
  $apellido = trim($_POST['apellido'] ?? '');
  $correo = trim($_POST['correo'] ?? '');
  $contraseña = $_POST['contraseña'] ?? '';
  $confirmar_contraseña = $_POST['confirmar_contraseña'] ?? '';

  if (!$nombre || !$apellido || !$correo || !$contraseña || !$confirmar_contraseña) {
    $mensaje = "Todos los campos son obligatorios.";
    $toastColor = "#dc3545";
  } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $mensaje = "Correo electrónico no válido.";
    $toastColor = "#dc3545";
  } elseif ($contraseña !== $confirmar_contraseña) {
    $mensaje = "Las contraseñas no coinciden.";
    $toastColor = "#dc3545";
  } else {
    try {
      $pdo = connectDB();

      $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE correo = ?");
      $stmt->execute([$correo]);

      if ($stmt->fetch()) {
        $mensaje = "El correo ya está registrado.";
        $toastColor = "#007bff";
      } else {
        $contraseñaHashed = password_hash($contraseña, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, apellido, correo, contraseña) VALUES (?, ?, ?, ?)");

        if ($stmt->execute([$nombre, $apellido, $correo, $contraseñaHashed])) {
          $mensaje = "Cuenta registrada con éxito. Redirigiendo al login...";
          $toastColor = "#28a745";
          $registroExitoso = true;

          // Redirigir después de 2 segundos
          header("refresh:2;url=../public/login.php");
        } else {
          $mensaje = "Error al registrar la cuenta.";
          $toastColor = "#dc3545";
        }
      }
    } catch (Exception $e) {
      $mensaje = "Error del servidor. Por favor, intente más tarde.";
      $toastColor = "#dc3545";
    }
  }
}
