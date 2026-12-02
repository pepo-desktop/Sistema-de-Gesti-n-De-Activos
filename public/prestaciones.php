<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

include_once("../database/db_connect.php");

// obtener activos
$activos = $pdo->query("SELECT id, nombre FROM activos ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

// buscar
$buscar = $_GET['buscar'] ?? '';
$usuario_id = $_SESSION['user_id'];

if ($buscar) {
  $stmt = $pdo->prepare("
    SELECT p.id, p.descripcion, p.fecha, p.estado, 
           p.destinatario_nombre, p.destinatario_contacto, 
           a.nombre AS activo_nombre, u.nombre AS prestador
    FROM prestaciones p
    JOIN usuarios u ON p.usuario_id = u.id
    JOIN activos a ON p.activo_id = a.id
    WHERE p.usuario_id = :usuario_id
      AND (
        p.descripcion LIKE :buscar 
        OR p.destinatario_nombre LIKE :buscar 
        OR p.destinatario_contacto LIKE :buscar
        OR a.nombre LIKE :buscar
      )
    ORDER BY p.fecha DESC
  ");
  $stmt->execute([
    ":buscar" => "%$buscar%",
    ":usuario_id" => $usuario_id
  ]);
  $prestaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
  $stmt = $pdo->prepare("
    SELECT p.id, p.descripcion, p.fecha, p.estado, 
           p.destinatario_nombre, p.destinatario_contacto, 
           a.nombre AS activo_nombre, u.nombre AS prestador
    FROM prestaciones p
    JOIN usuarios u ON p.usuario_id = u.id
    JOIN activos a ON p.activo_id = a.id
    WHERE p.usuario_id = :usuario_id
    ORDER BY p.fecha DESC
  ");
  $stmt->execute([":usuario_id" => $usuario_id]);
  $prestaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Prestaciones</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.css" rel="stylesheet">
  <script src="/assets/js/color-modes.js"></script>
  <link href="/assets/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="/assets/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="hold-transition d-flex align-items-center py-4 bg-body-tertiary">

  <div class="container">

    <!-- Botón regresar -->
    <div class="mb-3">
      <a href="../public/dashboard.php" class="btn btn-secondary">Regresar</a>
    </div>

    <h2 class="text-center mb-4">Prestaciones</h2>

    <!-- Botón agregar y buscador -->
    <div class="d-flex justify-content-between mb-3">
      <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#formAgregar" aria-expanded="false">
        Registrar Prestación
      </button>

      <!-- Barra de búsqueda -->
      <form method="GET" class="d-flex" role="search">
        <input class="form-control me-2" type="search" name="buscar" placeholder="Buscador">
        <button class="btn btn-outline-primary" type="submit">Buscar</button>
      </form>
    </div>

    <!-- Formulario colapsable -->
    <div class="collapse mb-4" id="formAgregar">
      <div class="card card-body">
        <form action="guardar_prestaciones.php" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Descripción</label>
              <input type="text" name="descripcion" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Activo</label>
              <select name="activo_id" class="form-select" required>
                <option value="">-- Selecciona un activo --</option>
                <?php foreach ($activos as $a): ?>
                  <option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Prestador</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['user_name']) ?>" disabled>
            </div>
            <div class="col-md-6">
              <label class="form-label">Destinatario (Nombre)</label>
              <input type="text" name="destinatario_nombre" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Destinatario (Contacto)</label>
              <input type="text" name="destinatario_contacto" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Estado</label>
              <select name="estado" class="form-select" required>
                <option value="activo">Activo</option>
                <option value="inactivo">Inactivo</option>
              </select>
            </div>
          </div>
          <div class="mt-3 text-end">
            <button type="submit" class="btn btn-success"> Guardar Prestación</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Listado de prestaciones -->
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Lista de Prestaciones</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-hover mt-3">
            <thead>
              <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Activo</th>
                <th>Prestador</th>
                <th>Destinatario</th>
                <th>Contacto</th>
                <th>Fecha</th>
                <th>Estado</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($prestaciones as $p): ?>
              <tr>
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['descripcion']) ?></td>
                <td><?= htmlspecialchars($p['activo_nombre']) ?></td>
                <td><?= htmlspecialchars($p['prestador']) ?></td>
                <td><?= htmlspecialchars($p['destinatario_nombre']) ?></td>
                <td><?= htmlspecialchars($p['destinatario_contacto']) ?></td>
                <td><?= htmlspecialchars($p['fecha']) ?></td>
                <td>
                  <span class="badge <?= $p['estado'] === 'activo' ? 'bg-success' : 'bg-danger' ?>">
                    <?= htmlspecialchars($p['estado']) ?>
                  </span>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</body>
</html>
