<?php
session_start();
include_once("../database/db_connect.php");

// verificar sesión
if (!isset($_SESSION['user_id'])) {
  die("Error: no hay sesión activa.");
}

$userId = $_SESSION['user_id'];
$rol    = $_SESSION['rol'] ?? 'usuario';

// valores por defecto de fecha
$fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
$fecha_fin    = $_GET['fecha_fin'] ?? date('Y-m-d');

// tabla seleccionada
$tabla = $_GET['tabla'] ?? "";

// ================= EXPORTAR =================
if (isset($_GET['export'])) {
  $export = $_GET['export'];

  if (in_array($export, ['activos','prestaciones'])) {
    $columnaFecha = ($export === "activos") ? "fecha_adquisicion" : "fecha";

    if ($export === "prestaciones") {
      $sql = "SELECT 
      p.id,
      p.descripcion,
      a.nombre AS activo_nombre,
      CONCAT(u.nombre, ' ', u.apellido) AS prestador,
      p.destinatario_nombre,
      p.destinatario_contacto,
      p.fecha,
      p.estado
      FROM prestaciones p
      JOIN activos a ON p.activo_id = a.id
      JOIN usuarios u ON p.usuario_id = u.id
      WHERE p.fecha BETWEEN :inicio AND :fin";

            // filtro por usuario si no es admin
      if ($rol !== "admin") {
        $sql .= " AND p.usuario_id = :usuario_id";
      }

      $sql .= " ORDER BY p.fecha DESC";

      $stmt = $pdo->prepare($sql);

      $params = [":inicio" => $fecha_inicio, ":fin" => $fecha_fin];
      if ($rol !== "admin") {
        $params[":usuario_id"] = $userId;
      }

      $stmt->execute($params);
    } else {
            // activos (sin filtro de usuario)
      $sql = "SELECT * FROM activos WHERE $columnaFecha BETWEEN :inicio AND :fin ORDER BY $columnaFecha DESC";
      $stmt = $pdo->prepare($sql);
      $stmt->execute([":inicio" => $fecha_inicio, ":fin" => $fecha_fin]);
    }

    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=reporte_" . $export . ".xls");
    echo "\xEF\xBB\xBF";
    echo "<table border='1'>";
    echo "<tr>";
    foreach (array_keys($data[0] ?? []) as $columna) {
      echo "<th>" . htmlspecialchars($columna) . "</th>";
    }
    echo "</tr>";
    foreach ($data as $fila) {
      echo "<tr>";
      foreach ($fila as $valor) {
        echo "<td>" . htmlspecialchars($valor) . "</td>";
      }
      echo "</tr>";
    }
    echo "</table>";
    exit;
  }

    // ================= EXPORTAR AMBOS =================
 // ================= EXPORTAR AMBOS =================
if ($export === "ambos") {
    // --------- ACTIVOS ---------
    $sql = "SELECT * FROM activos 
            WHERE fecha_adquisicion BETWEEN :inicio AND :fin";
    if ($rol !== "admin") {
        $sql .= " AND usuario_id = :usuario_id";
    }
    $sql .= " ORDER BY fecha_adquisicion DESC";

    $stmt = $pdo->prepare($sql);
    $params = [":inicio" => $fecha_inicio, ":fin" => $fecha_fin];
    if ($rol !== "admin") {
        $params[":usuario_id"] = $userId;
    }
    $stmt->execute($params);
    $activos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --------- PRESTACIONES ---------
    $sql = "SELECT 
                p.id,
                p.descripcion,
                a.nombre AS activo_nombre,
                CONCAT(u.nombre, ' ', u.apellido) AS prestador,
                p.destinatario_nombre,
                p.destinatario_contacto,
                p.fecha,
                p.estado
            FROM prestaciones p
            JOIN activos a ON p.activo_id = a.id
            JOIN usuarios u ON p.usuario_id = u.id
            WHERE p.fecha BETWEEN :inicio AND :fin";
    if ($rol !== "admin") {
        $sql .= " AND p.usuario_id = :usuario_id";
    }
    $sql .= " ORDER BY p.fecha DESC";

    $stmt = $pdo->prepare($sql);
    $params = [":inicio" => $fecha_inicio, ":fin" => $fecha_fin];
    if ($rol !== "admin") {
        $params[":usuario_id"] = $userId;
    }
    $stmt->execute($params);
    $prestaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --------- EXPORTACIÓN ---------
    header("Content-Type: application/vnd.ms-excel; charset=utf-8");
    header("Content-Disposition: attachment; filename=reporte_combinado.xls");
    echo "\xEF\xBB\xBF";

    // hoja activos
    echo "<table border='1'>";
    echo "<tr><th colspan='9'>Reporte de Activos</th></tr>";
    if (!empty($activos)) {
        echo "<tr>";
        foreach (array_keys($activos[0]) as $columna) {
            echo "<th>" . htmlspecialchars($columna) . "</th>";
        }
        echo "</tr>";
        foreach ($activos as $a) {
            echo "<tr>";
            foreach ($a as $valor) {
                echo "<td>" . htmlspecialchars($valor) . "</td>";
            }
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='9'>No hay datos</td></tr>";
    }
    echo "</table><br><br>";

    // hoja prestaciones
    echo "<table border='1'>";
    echo "<tr><th colspan='7'>Reporte de Prestaciones</th></tr>";
    if (!empty($prestaciones)) {
        echo "<tr>";
        foreach (array_keys($prestaciones[0]) as $columna) {
            echo "<th>" . htmlspecialchars($columna) . "</th>";
        }
        echo "</tr>";
        foreach ($prestaciones as $p) {
            echo "<tr>";
            foreach ($p as $valor) {
                echo "<td>" . htmlspecialchars($valor) . "</td>";
            }
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='7'>No hay datos</td></tr>";
    }
    echo "</table>";
    exit;
}




        // prestaciones
  $sql = "SELECT 
  p.id,
  p.descripcion,
  a.nombre AS activo_nombre,
  CONCAT(u.nombre, ' ', u.apellido) AS prestador,
  p.destinatario_nombre,
  p.destinatario_contacto,
  p.fecha,
  p.estado
  FROM prestaciones p
  JOIN activos a ON p.activo_id = a.id
  JOIN usuarios u ON p.usuario_id = u.id
  WHERE p.fecha BETWEEN :inicio AND :fin";

  if ($rol !== "admin") {
    $sql .= " AND p.usuario_id = :usuario_id";
  }

  $sql .= " ORDER BY p.fecha DESC";

  $stmt = $pdo->prepare($sql);
  $params = [":inicio" => $fecha_inicio, ":fin" => $fecha_fin];
  if ($rol !== "admin") {
    $params[":usuario_id"] = $userId;
  }
  $stmt->execute($params);
  $prestaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

  header("Content-Type: application/vnd.ms-excel; charset=utf-8");
  header("Content-Disposition: attachment; filename=reporte_combinado.xls");
  echo "\xEF\xBB\xBF";

        // hoja activos
        // activos
  $sql = "SELECT * FROM activos 
  WHERE fecha_adquisicion BETWEEN :inicio AND :fin";

  if ($rol !== "admin") {
    $sql .= " AND usuario_id = :usuario_id";
  }

  $sql .= " ORDER BY fecha_adquisicion DESC";

  $stmt = $pdo->prepare($sql);
  $params = [":inicio" => $fecha_inicio, ":fin" => $fecha_fin];
  if ($rol !== "admin") {
    $params[":usuario_id"] = $userId;
  }
  $stmt->execute($params);
  $activos = $stmt->fetchAll(PDO::FETCH_ASSOC);


        // hoja prestaciones
  echo "<table border='1'>";
  echo "<tr><th colspan='7'>Reporte de Prestaciones</th></tr>";
  if (!empty($prestaciones)) {
    echo "<tr>";
    foreach (array_keys($prestaciones[0]) as $columna) {
      echo "<th>" . htmlspecialchars($columna) . "</th>";
    }
    echo "</tr>";
    foreach ($prestaciones as $p) {
      echo "<tr>";
      foreach ($p as $valor) {
        echo "<td>" . htmlspecialchars($valor) . "</td>";
      }
      echo "</tr>";
    }
  } else {
    echo "<tr><td colspan='7'>No hay datos</td></tr>";
  }
  echo "</table>";
  exit;
}

?>

<?php
// Inicializar arrays vacíos
$activos = [];
$prestaciones = [];

if ($tabla === "activos" || $tabla === "ambos") {
  $sql = "
  SELECT a.*, u.nombre AS responsable, a.usuario_id
  FROM activos a
  LEFT JOIN usuarios u ON a.usuario_id = u.id
  WHERE (:fecha_inicio IS NULL OR a.fecha_adquisicion >= :fecha_inicio)
  AND (:fecha_fin IS NULL OR a.fecha_adquisicion <= :fecha_fin)
  ";
  if ($rol !== "admin") {
    $sql .= " AND a.usuario_id = :usuario_id";
  }
  $sql .= " ORDER BY a.id DESC";

  $stmt = $pdo->prepare($sql);
  $params = [
    ":fecha_inicio" => $fecha_inicio ?: null,
    ":fecha_fin"    => $fecha_fin ?: null
  ];
  if ($rol !== "admin") {
    $params[":usuario_id"] = $userId;
  }
  $stmt->execute($params);
  $activos = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

if ($tabla === "prestaciones" || $tabla === "ambos") {
  $sql = "
  SELECT p.*, a.nombre AS activo_nombre, u.nombre AS prestador, p.usuario_id
  FROM prestaciones p
  JOIN activos a ON p.activo_id = a.id
  JOIN usuarios u ON p.usuario_id = u.id
  WHERE (:fecha_inicio IS NULL OR p.fecha >= :fecha_inicio)
  AND (:fecha_fin IS NULL OR p.fecha <= :fecha_fin)
  ";
  if ($rol !== "admin") {
    $sql .= " AND p.usuario_id = :usuario_id";
  }
  $sql .= " ORDER BY p.id DESC";

  $stmt = $pdo->prepare($sql);
  $params = [
    ":fecha_inicio" => $fecha_inicio ?: null,
    ":fecha_fin"    => $fecha_fin ?: null
  ];
  if ($rol !== "admin") {
    $params[":usuario_id"] = $userId;
  }
  $stmt->execute($params);
  $prestaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>


<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reportes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="/assets/js/color-modes.js"></script>
  <link href="/assets/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="/assets/dist/js/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>

  

  <style>

    .bi {
      vertical-align:-.125em;
      fill:currentColor
    }


    .btn-bd-primary{
      --bd-violet-bg: #074875;
      --bd-violet-rgb: 112.520718, 44.062154, 249.437846;
      --bs-btn-font-weight: 600;
      --bs-btn-color: var(--bs-white);
      --bs-btn-bg: var(--bd-violet-bg);
      --bs-btn-border-color: var(--bd-violet-bg);
      --bs-btn-hover-color: var(--bs-white);
      --bs-btn-hover-bg: #133C59;
      --bs-btn-hover-border-color: #133C59;
      --bs-btn-focus-shadow-rgb: var(--bd-violet-rgb);
      --bs-btn-active-color: var(--bs-btn-hover-color);
      --bs-btn-active-bg: #103150;
      --bs-btn-active-border-color: #103150
    }


    .bd-mode-toggle .bi{
      width:1em;
      height:1em
    }

  </style>


</head>
<body class="hold-transition d-flex align-items-center py-4 bg-body-tertiary">



  <svg xmlns="http://www.w3.org/2000/svg" class="d-none">

  </svg>

  <div class="dropdown position-fixed bottom-0 end-0 mb-3 me-3 bd-mode-toggle">
    <button class="btn btn-bd-primary py-2 dropdown-toggle d-flex align-items-center" id="bd-theme" type="button" aria-expanded="false" data-bs-toggle="dropdown" aria-label="Toggle theme (auto)">
      <svg class="bi my-1 theme-icon-active" aria-hidden="true">
        <use href="#circle-half"></use>
      </svg>
      <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
    </button>

    <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="bd-theme-text">
      <li>

        <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light" aria-pressed="false">
          <svg class="bi me-2 opacity-50" aria-hidden="true">
            <use href="#sun-fill">
              #shadow-root (closed)
              <symbol id="sun-fill" viewBox="0 0 16 16"> <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"></path> </symbol>
            </use>
          </svg>
          Luz
          <svg class="bi ms-auto d-none" aria-hidden="true"><use href="#check2"></use></svg>
        </button>
      </li>


      <li>
        <button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark" aria-pressed="false">
          <svg class="bi me-2 opacity-50" aria-hidden="true">
            <use href="#moon-stars-fill">

              <symbol id="moon-stars-fill" viewBox="0 0 16 16"> <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"></path> <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"></path> </symbol>

            </use>
          </svg>
          Oscuro
          <svg class="bi ms-auto d-none" aria-hidden="true"><use href="#check2"></use></svg>
        </button>
      </li>
      <li>
        <button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto" aria-pressed="true">
          <svg class="bi me-2 opacity-50" aria-hidden="true">
            <use href="#circle-half">

              <symbol id="circle-half" viewBox="0 0 16 16"> <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"></path> </symbol>

            </use>
          </svg>
          Automático
          <svg class="bi ms-auto d-none" aria-hidden="true"><use href="#check2"></use></svg>
        </button>
      </li>
    </ul>
  </div>









  <div class="container py-5">
    <div class="mb-3">
      <a href="../public/dashboard.php" class="btn btn-secondary">Regresar</a>
    </div>

    <h1 class="mb-4 text-center "> Generar Reporte</h1>

    <!-- selector -->
    <div class="card shadow mb-4">
      <div class="card-header bg-primary text-white">Selecciona el reporte</div>
      <div class="card-body">
        <form method="GET" class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Tabla</label>
            <select name="tabla" class="form-select" required>
              <option value="">-- Selecciona --</option>
              <option value="activos" <?= $tabla==="activos"?"selected":"" ?>>Activos</option>
              <option value="prestaciones" <?= $tabla==="prestaciones"?"selected":"" ?>>Prestaciones</option>
              <option value="ambos" <?= $tabla==="ambos"?"selected":"" ?>>Ambos</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha inicio</label>
            <input type="date" name="fecha_inicio" class="form-control" value="<?= htmlspecialchars($fecha_inicio) ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Fecha fin</label>
            <input type="date" name="fecha_fin" class="form-control" value="<?= htmlspecialchars($fecha_fin) ?>">
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary btn-block w-100">Ver</button>
          </div>
        </form>
      </div>
    </div>

    <?php if ($tabla === "activos" || $tabla === "ambos"): ?>
      <div class="card shadow mb-4">
        <div class="card-header bg-secondary text-white d-flex justify-content-between">
          <span>Activos</span>
          <a class="btn btn-primary btn-block" href="?export=activos&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>">Exportar a Excel</a>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Marca</th>
                <th>Descripcion</th>
                <th>Valor</th>
                <th>Fecha adquisicion</th>
                <th>Estado</th>
                <th>Ubicacion</th>
                <th>Responsable</th>
                <th>Usuario ID</th> <!-- agregado -->
              </tr>
            </thead>
            <tbody>
              <?php foreach ($activos as $a): ?>
                <tr>
                  <td><?= $a['id'] ?></td>
                  <td><?= htmlspecialchars($a['nombre']) ?></td>
                  <td><?= htmlspecialchars($a['marca']) ?></td>
                  <td><?= htmlspecialchars($a['descripcion']) ?></td>
                  <td>$<?= htmlspecialchars($a['valor']) ?></td>
                  <td><?= htmlspecialchars($a['fecha_adquisicion']) ?></td>
                  <td><?= htmlspecialchars($a['estado']) ?></td>
                  <td><?= htmlspecialchars($a['ubicacion']) ?></td>
                  <td><?= htmlspecialchars($a['responsable']) ?></td>
                  <td><?= htmlspecialchars($a['usuario_id']) ?></td> <!-- agregado -->
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($tabla === "prestaciones" || $tabla === "ambos"): ?>
      <div class="card shadow mb-4">
        <div class="card-header bg-secondary text-white d-flex justify-content-between">
          <span>Prestaciones</span>
          <a class="btn btn-primary btn-block" href="?export=prestaciones&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>">Exportar a Excel</a>
        </div>
        <div class="card-body">
          <table class="table table-bordered table-striped">
            <thead class="table-dark">
              <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Activo</th>
                <th>Prestador</th>
                <th>Destinatario</th>
                <th>Contacto</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Usuario ID</th> <!-- agregado -->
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
                    <span class="badge <?= $p['estado']==='activo'?'bg-success':($p['estado']==='inactivo'?'bg-secondary':'bg-danger') ?>">
                      <?= htmlspecialchars($p['estado']) ?>
                    </span>
                  </td>
                  <td><?= htmlspecialchars($p['usuario_id']) ?></td> <!-- agregado -->
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($tabla === "ambos"): ?>
      <div class="text-center mt-3">
        <a class="btn btn-primary btn-block" href="?export=ambos&fecha_inicio=<?= $fecha_inicio ?>&fecha_fin=<?= $fecha_fin ?>">Exportar a Excel combinado</a>
      </div>
    <?php endif; ?>
  </div>

</div>
</body>
</html>










