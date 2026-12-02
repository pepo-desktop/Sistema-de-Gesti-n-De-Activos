<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('Location: login.php');
  exit;
}

$userName = htmlspecialchars($_SESSION['user_name']);
$userId = $_SESSION['user_id'];


include_once("../database/db_connect.php");
?>




<!DOCTYPE html>
<html data-bs-theme="auto" lang="es">

<head>
  <meta charset="UTF-8">
  <title>Gestión de Activos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.css" rel="stylesheet">

  <script src="/assets/js/color-modes.js"></script>
  <link href="/assets/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="/assets/dist/js/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>



  <style>
    body {
      background: #f4f6f9;
    }

    .container {
      margin-top: 40px;
    }

    .card {
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    table {
      background: white;
    }

    .table th {
      background: #0d6efd;
      color: white;
    }

    .bi {
      vertical-align: -.125em;
      fill: currentColor
    }

    .btn-bd-primary {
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

    .bd-mode-toggle .bi {
      width: 1em;
      height: 1em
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





  <div class="container">

    <!-- Botón regresar -->
    <div class="mb-3">
      <a href="../public/dashboard.php" class="btn btn-secondary"> Regresar</a>
    </div>

    <h2 class="text-center mb-4"> Activos </h2>

    <!-- Botón agregar -->
    <div class="d-flex justify-content-between mb-3">
      <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#formAgregar" aria-expanded="false">
       Agregar Activo
     </button>

     <!-- Barra de búsqueda -->
     <form method="GET" class="d-flex" role="search">
      <input class="form-control me-2" type="search" name="buscar" placeholder="Buscador">
      <button class="btn btn-outline-primary" type="submit"> Buscar</button>
    </form>
  </div>

  <!-- Formulario colapsable -->
  <div class="collapse mb-4" id="formAgregar">
    <div class="card card-body">
      <form method="POST" action="guardar.php">
        <div class="row g-3"> 
          <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Marca</label>
            <input type="text" name="marca" class="form-control">
          </div>
          <div class="col-12">
            <label class="form-label">Descripción</label>
            <textarea name="descripcion" class="form-control"></textarea>
          </div>
          <div class="col-md-4">
            <label class="form-label">Valor</label>
            <input type="number" step="0.01" name="valor" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Fecha de adquisición</label>
            <input type="date" name="fecha_adquisicion" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select">
              <option value="activo">Activo</option>
              <option value="inactivo">Inactivo</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Ubicación</label>
            <input type="text" name="ubicacion" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Responsable</label>
            <select name="responsable" class="form-select" required>
              <?php
              $usuarios = $pdo->query("SELECT id, nombre FROM usuarios ORDER BY nombre ASC");
              while ($u = $usuarios->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$u['id']}'>{$u['nombre']}</option>";
              }
              ?>
            </select>


            
          </div>
        </div>
        <div class="mt-3 text-end">
          <button type="submit" class="btn btn-success"> Guardar Activo</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Listado de activos -->
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Lista de Activos</h5>
      <div class="table-responsive">
        <table class="table table-bordered table-hover mt-3">
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Marca</th>
              <th>Descripción</th>
              <th>Valor</th>
              <th>Fecha adquisición</th>
              <th>Estado</th>
              <th>Ubicación</th>
              <th>Responsable</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $buscar = $_GET['buscar'] ?? '';
            $usuario_id = $_SESSION['user_id'];
            if ($buscar) {
              $stmt = $pdo->prepare("SELECT * FROM activos 
                WHERE usuario_id = :usuario_id 
                AND (nombre LIKE :buscar OR marca LIKE :buscar) 
                ORDER BY id DESC");


              $stmt->execute([
                ":usuario_id" => $usuario_id,
                ":buscar" => "%$buscar%"
              ]);
            } else {
              $stmt = $pdo->prepare("SELECT * FROM activos 
                WHERE usuario_id = :usuario_id 
                ORDER BY id DESC");
              $stmt->execute([":usuario_id" => $usuario_id]);
            }




          while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['nombre']}</td>
            <td>{$row['marca']}</td>
            <td>{$row['descripcion']}</td>
            <td>\${$row['valor']}</td>
            <td>{$row['fecha_adquisicion']}</td>
            <td>{$row['estado']}</td>
            <td>{$row['ubicacion']}</td>
            <td>{$row['responsable']}</td>
            </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>


</body>

</html>