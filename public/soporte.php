<?php
require_once __DIR__ . '/../includes/email_config.php';

// Incluimos PHPMailer manualmente
require_once __DIR__ . '/../PHPMailer/PHPMailer.php';
require_once __DIR__ . '/../PHPMailer/SMTP.php';
require_once __DIR__ . '/../PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mensaje = "";
$toastColor = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $asunto = $_POST['asunto'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';

    try {
        $mail = new PHPMailer(true);
        // Configuración desde email_config.php
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(FROM_EMAIL, FROM_NAME);
        $mail->addAddress('groupzapote.actitech@gmail.com', 'Soporte ActiTech');

        $mail->isHTML(true);
        $mail->Subject = "[$asunto] - Soporte de $nombre";
        $mail->Body    = "
            <h3>Solicitud de soporte</h3>
            <p><strong>Nombre:</strong> {$nombre}</p>
            <p><strong>Correo:</strong> {$correo}</p>
            <p><strong>Asunto:</strong> {$asunto}</p>
            <p><strong>Descripción:</strong><br>{$descripcion}</p>
        ";

        $mail->send();
        $mensaje = " Gracias, tu mensaje fue enviado con éxito. Nos contactaremos contigo en cuanto tu caso sea atendido.";
        $toastColor = "#074875"; // azul de la empresa
    } catch (Exception $e) {
        $mensaje = " Error al enviar el mensaje, vuelve a intentarlo.: {$mail->ErrorInfo}";
        $toastColor = "#dc3545"; // rojo de error
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="auto">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>ActiTech | Soporte</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.css">
  <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.css">
  <link rel="stylesheet" href="../dist/css/adminlte.css">
  <link href="/assets/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="../dist/css/adminlte.css">
  <script src="/assets/js/color-modes.js"></script>
  <link href="/assets/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="/assets/dist/js/bootstrap.bundle.min.js" class="astro-vvvwv3sm"></script>

  <script src="/assets/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    .btn-bd-primary{
      --bd-violet-bg: #074875;
      --bs-btn-font-weight: 600;
      --bs-btn-color: #fff;
      --bs-btn-bg: var(--bd-violet-bg);
      --bs-btn-border-color: var(--bd-violet-bg);
      --bs-btn-hover-color: #fff;
      --bs-btn-hover-bg: #133C59;
      --bs-btn-hover-border-color: #133C59;
    }
    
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
<body class="d-flex align-items-center py-4 bg-body-tertiary hold-transition login-page">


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



<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <img class="mb-3" src="assets/img/ppl.png" alt="logo" width="50" height="50">
      <span class="fs-2"><b>Acti</b>Tech</span>
    </div>
    <div class="card-body">
      <h4 class="login-box-msg"> Soporte Técnico </h4>

      <?php if (!empty($mensaje)): ?>
        <div class="alert alert-dismissible fade show text-center"
             style="background-color: <?= htmlspecialchars($toastColor) ?>; color: white; border: none;">
          <?= htmlspecialchars($mensaje) ?>
        </div>
        <div class="text-center mt-3">
          <button onclick="window.history.back()" class="btn btn-bd-primary">
            <i class="fas fa-arrow-left"></i> Regresar
          </button>
        </div>
      <?php else: ?>
        <form method="post" action="">
          <div class="input-group mb-3">
            <input type="text" class="form-control" name="nombre" placeholder="Nombre completo" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-user"></span></div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="email" class="form-control" name="correo" placeholder="Correo electrónico" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-envelope"></span></div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="text" class="form-control" name="asunto" placeholder="Asunto" required>
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-tag"></span></div>
            </div>
          </div>
          <div class="input-group mb-3">
            <textarea class="form-control" name="descripcion" placeholder="Describe tu problema" rows="4" required></textarea>
          </div>
          <div class="row">
            <div class="col-12">
              <button type="submit" class="btn btn-bd-primary btn-block">
                <i class="fas fa-paper-plane"></i> Enviar
              </button>
            </div>
          </div>
          <div class="text-center mt-3">
          <button onclick="window.history.back()" class="btn btn-bd-primary">
            <i class=""></i> Regresar
          </button>
        </div>
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<script src="../plugins/jquery/jquery.js"></script>
<script src="../plugins/bootstrap/js/bootstrap.bundle.js"></script>
<script src="../dist/js/adminlte.js"></script>


</body>
</html>
