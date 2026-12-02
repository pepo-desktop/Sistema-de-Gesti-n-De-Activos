<?php
include("conexion.php");

$texto = $_GET["texto"] ?? "";
$stmt = $pdo->prepare("SELECT * FROM activos 
                       WHERE nombre LIKE :texto OR descripcion LIKE :texto OR estado LIKE :texto
                       ORDER BY id DESC");
$stmt->execute([":texto" => "%$texto%"]);

echo "<table><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Valor</th><th>Fecha adquisición</th><th>Estado</th></tr>";
while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
  echo "<tr>
          <td>{$fila['id']}</td>
          <td>{$fila['nombre']}</td>
          <td>{$fila['descripcion']}</td>
          <td>{$fila['valor']}</td>
          <td>{$fila['fecha_acquisicion']}</td>
          <td>{$fila['estado']}</td>
        </tr>";
}
echo "</table>";
?>
