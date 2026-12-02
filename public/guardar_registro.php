<?php
require_once __DIR__ . '/../database/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = trim($_POST['tipo'] ?? '');
    $detalle = trim($_POST['detalle'] ?? '');

    if (!empty($tipo)) {
        $sql = "INSERT INTO registros (tipo, detalle) VALUES (:tipo, :detalle)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':tipo' => $tipo,
            ':detalle' => $detalle
        ]);

        header("Location: registros.php?msg=ok");
        exit;
    } else {
        header("Location: registros.php?msg=error");
        exit;
    }
} else {
    header("Location: registros.php");
    exit;
}
