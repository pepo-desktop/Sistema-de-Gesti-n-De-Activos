<?php
require_once __DIR__ . '/../database/db_connect.php';
require_once __DIR__ . '/../includes/email_helper2.php'; // Archivo que enviará el código al correo

$mensaje = '';
$toastColor = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = trim($_POST['correo']);

    // Verificar que exista en la base de datos
    $stmt = $pdo->prepare("SELECT id, nombre FROM usuarios WHERE correo = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if ($usuario) {
        $otp = rand(100000, 999999); 
        $expiracion = date('Y-m-d H:i:s', time() + 600); // 10 minutos

        // Guardar OTP en DB
        $update = $pdo->prepare("UPDATE usuarios SET otp = ?, otp_expiracion = ? WHERE id = ?");
        $update->execute([$otp, $expiracion, $usuario['id']]);

        // Enviar OTP
        if (enviarOTP($correo, $otp, $usuario['nombre'])) {
            header("Location: verifyforgot_otp.php?correo=" . urlencode($correo));
            exit;
        } else {
            echo "Error enviando el código.";
        }
    } else {
        echo "Correo no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html data-bs-theme="auto" lang="es">
<head>
  <meta charset="UTF-8">
  <title>ActiTech | Recuperar contraseña</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.css">
  <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.css">
  <link rel="stylesheet" href="../dist/css/adminlte.css">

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
<body class="d-flex align-items-center py-4 bg-body-tertiary hold-transition register-page">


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






<div class="register-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <img class="mb-3" src="assets/img/ppl.png" alt="" width="50" height="50">
      <span class="fs-2"><b>Acti</b>Tech</span>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Ingrese su correo para recuperar la cuenta</p>

      <?php if (!empty($mensaje)): ?>
        <div class="alert alert-dismissible fade show" style="background-color: <?= htmlspecialchars($toastColor) ?>; color: white;">
          <?= htmlspecialchars($mensaje) ?>
        </div>
      <?php endif; ?>

      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="email" name="correo" class="form-control" placeholder="Correo..." required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-envelope"></span></div>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-primary btn-block">Enviar código</button>
          </div>
        </div>
      </form>
      <hr>
      <p class="text-center">
        
        <a href="login.php" class="text-center">Volver al login</a>
      </p>
      
    </div>
  </div>
</div>

<script src="../plugins/jquery/jquery.js"></script>
<script src="../plugins/bootstrap/js/bootstrap.bundle.js"></script>
<script src="../dist/js/adminlte.js"></script>
</body>
</html>
