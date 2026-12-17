<?php
// Configuración de email para PHPMailer
// IMPORTANTE: Cambiar estos valores por tus credenciales reales

// Configuración SMTP
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');

// Credenciales de Gmail
define('SMTP_USERNAME', 'groupzapote.actitech@gmail.com'); // Cambiar por tu correo Gmail
define('SMTP_PASSWORD', 'ovevszrjdklkvlgv'); // Cambiar por tu contraseña de aplicación

// Configuración del remitente
define('FROM_EMAIL', 'groupzapote.actitech@gmail.com'); // Debe ser el mismo que SMTP_USERNAME
define('FROM_NAME', 'ActiTech');

// Nota: Para usar Gmail, necesitas:
// 1. Habilitar la verificación en dos pasos en tu cuenta de Google
// 2. Generar una contraseña de aplicación específica para esta aplicación
// 3. Usar esa contraseña de aplicación en lugar de tu contraseña normal
