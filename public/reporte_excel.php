<?php
session_start();

try {
    $pdo = new PDO("mysql:host=localhost;dbname=gestion_activos;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

if (!isset($_SESSION['user_id'])) {
    die("Error: no hay sesión activa");
}

$usuario_id = $_SESSION['user_id'];

if (!isset($_GET['tabla'])) {
    die("No se seleccionó ninguna tabla.");
}

$tabla = $_GET['tabla'];

// Validar tablas permitidas
$tablasPermitidas = ["activos", "prestaciones", "mantenimientos"];
if (!in_array($tabla, $tablasPermitidas)) {
    die("Tabla no permitida.");
}

// Consulta según la tabla
if ($tabla === "prestaciones") {
    $sql = "
        SELECT 
            p.id,
            p.descripcion,
            p.fecha,
            p.estado,
            u.nombre AS prestador,
            p.destinatario_nombre,
            p.destinatario_contacto,
            a.nombre AS activo
        FROM prestaciones p
        JOIN usuarios u ON p.usuario_id = u.id
        JOIN activos a ON p.activo_id = a.id
        WHERE p.usuario_id = :usuario_id
        ORDER BY p.id DESC
    ";
} elseif ($tabla === "activos") {
    $sql = "SELECT * FROM activos WHERE usuario_id = :usuario_id ORDER BY id DESC";
} elseif ($tabla === "mantenimientos") {
    $sql = "SELECT * FROM mantenimientos WHERE usuario_id = :usuario_id ORDER BY id DESC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute([':usuario_id' => $usuario_id]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!$data) {
    die("No hay datos en la tabla $tabla.");
}

// Nombre del archivo
$filename = "reporte_" . $tabla . ".xls";

// Cabeceras para forzar descarga como Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Abrimos salida
$salida = fopen("php://output", "w");

// Encabezados
fputcsv($salida, array_keys($data[0]), "\t");

// Filas de datos
foreach ($data as $fila) {
    foreach ($fila as $k => $v) {
        // Si la columna es "valor", darle formato con $
        if ($k === "valor" && is_numeric($v)) {
            $fila[$k] = "$" . number_format($v, 2, ',', '.');
        }
    }
    fputcsv($salida, $fila, "\t");
}

fclose($salida);
exit;
