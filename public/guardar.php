


<?php
session_start();
include_once("../database/db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $marca = $_POST["marca"];
    $descripcion = $_POST["descripcion"];
    $valor = $_POST["valor"];
    $fecha = $_POST["fecha_adquisicion"];
    $estado = $_POST["estado"];
    $ubicacion = $_POST["ubicacion"];
    $responsable = $_POST["responsable"];
    $usuario_id = $_SESSION['user_id'];

    $sql = "INSERT INTO activos 
            (nombre, marca, descripcion, valor, fecha_adquisicion, estado, ubicacion, responsable, usuario_id)
            VALUES (:nombre, :marca, :descripcion, :valor, :fecha, :estado, :ubicacion, :responsable, :usuario_id)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":nombre" => $nombre,
        ":marca" => $marca,
        ":descripcion" => $descripcion,
        ":valor" => $valor,
        ":fecha" => $fecha,
        ":estado" => $estado,
        ":ubicacion" => $ubicacion,
        ":responsable" => $responsable,
        ":usuario_id" => $usuario_id
    ]);

    header("Location: activos.php");
    exit;
}

