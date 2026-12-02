<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

include_once("../database/db_connect.php");

// buscar
$buscar = $_GET['buscar'] ?? '';
if ($buscar) {
  $stmt = $pdo->prepare("SELECT id, nombre, email, rol FROM usuarios 
                         WHERE nombre LIKE :buscar OR email LIKE :buscar 
                         ORDER BY nombre ASC");
  $stmt->execute([":buscar" => "%$buscar%"]);
  $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
  $usuarios = $pdo->query("SELECT id, nombre, email, rol FROM usuarios ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Gestión de Usuarios</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.css" rel="stylesheet">

  <style>
    body { background: #f4f6f9; }
    .container { margin-top: 40px; }
    .card { border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    table { background: white; }
    .table th { background: #0d6efd; color: white; }
  </style>
</head>
<body class="d-flex align-items-center py-4 bg-body-tertiary">

  <div class="container">

    <!-- Botón regresar -->
    <div class="mb-3">
      <a href="../public/dashboard.php" class="btn btn-secondary">⬅️ Regresar</a>
    </div>

    <h2 class="text-center mb-4">👥 Gestión de Usuarios</h2>

    <!-- Botón agregar y buscador -->
    <div class="d-flex justify-content-between mb-3">
      <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#formAgregar" aria-expanded="false">
        ➕ Registrar Usuario
      </button>

      <!-- Barra de búsqueda -->
      <form method="GET" class="d-flex" role="search">
        <input class="form-control me-2" type="search" name="buscar" placeholder="Buscar usuario">
        <button class="btn btn-outline-primary" type="submit">🔍 Buscar</button>
      </form>
    </div>

    <!-- Formulario colapsable -->
    <div class="collapse mb-4" id="formAgregar">
      <div class="card card-body">
        <form action="guardar_usuario.php" method="POST">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nombre</label>
              <input type="text" name="nombre" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Correo</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Contraseña</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Rol</label>
              <select name="rol" class="form-select" required>
                <option value="admin">Administrador</option>
                <option value="usuario">Usuario</option>
              </select>
            </div>
          </div>
          <div class="mt-3 text-end">
            <button type="submit" class="btn btn-success">💾 Guardar Usuario</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Listado de usuarios -->
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Lista de Usuarios</h5>
        <div class="table-responsive">
          <table class="table table-bordered table-hover mt-3">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Rol</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($usuarios as $u): ?>
              <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['rol']) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.js"></script>
</body>
</html>
