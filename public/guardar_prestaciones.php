<?php
session_start();
require_once("../database/db_connect.php");

if (!isset($_SESSION['user_id'])) {
    die("Error: no hay sesión activa");
}

// Datos del formulario
$descripcion          = $_POST['descripcion'] ?? '';
$activo_id            = $_POST['activo_id'] ?? '';
$usuario_id           = $_SESSION['user_id']; 
$destinatario_nombre  = $_POST['destinatario_nombre'] ?? '';
$destinatario_contacto= $_POST['destinatario_contacto'] ?? '';
$estado               = $_POST['estado'] ?? 'activo';

if ($descripcion && $activo_id && $usuario_id && $destinatario_nombre && $destinatario_contacto) {
    $stmt = $pdo->prepare("
        INSERT INTO prestaciones (descripcion, fecha, estado, usuario_id, destinatario_nombre, destinatario_contacto, activo_id) 
        VALUES (:descripcion, NOW(), :estado, :usuario_id, :destinatario_nombre, :destinatario_contacto, :activo_id)
    ");

    $stmt->execute([
        ':descripcion' => $descripcion,
        ':estado' => $estado,
        ':usuario_id' => $usuario_id,
        ':destinatario_nombre' => $destinatario_nombre,
        ':destinatario_contacto' => $destinatario_contacto,
        ':activo_id' => $activo_id
    ]);

    header("Location: prestaciones.php?msg=guardado");
    exit;
} else {
    echo "Error: faltan datos obligatorios.";
}
