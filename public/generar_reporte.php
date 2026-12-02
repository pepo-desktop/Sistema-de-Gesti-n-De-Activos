<?ph<?php
session_start();
require_once __DIR__ . '/../database/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Error: no hay sesión activa");
}

$usuario_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'] ?? '';

    if ($tipo === 'activos') {
        $sql = "SELECT * FROM activos WHERE usuario_id = :usuario_id";
    } elseif ($tipo === 'prestaciones') {
        $sql = "SELECT * FROM prestaciones WHERE usuario_id = :usuario_id";
    } elseif ($tipo === 'registros') {
        $sql = "SELECT * FROM registros WHERE usuario_id = :usuario_id";
    } else {
        die("Tipo de reporte no válido");
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $usuario_id]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte - <?php echo htmlspecialchars($tipo); ?></title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
  <h2 class="mb-3">Reporte de <?php echo ucfirst(htmlspecialchars($tipo)); ?></h2>
  <a href="reportes.php" class="btn btn-secondary mb-3">⬅ Regresar</a>

  <?php if (!empty($resultados)): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <?php foreach (array_keys($resultados[0]) as $columna): ?>
              <th><?php echo ucfirst(htmlspecialchars($columna)); ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($resultados as $fila): ?>
            <tr>
              <?php foreach ($fila as $valor): ?>
                <td><?php echo htmlspecialchars($valor); ?></td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-warning">No hay datos disponibles para este reporte.</div>
  <?php endif; ?>
</div>

</body>
</html>
