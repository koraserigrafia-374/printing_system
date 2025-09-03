<?php
// config.php - Configuración del Sistema de Impresión
define('DB_HOST', 'localhost');
define('DB_NAME', 'printing_system');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_URL', 'http://localhost/printing_system');
define('SITE_NAME', 'Sistema de Impresión');
define('COMPANY_NAME', 'Mi Empresa de Impresión');

// Configuración de email
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_email@gmail.com');
define('SMTP_PASS', 'tu_password');

// Configuración de WhatsApp
define('WHATSAPP_TOKEN', 'tu_token_aqui');
define('WHATSAPP_PHONE', '+1234567890');

// Configuración general
date_default_timezone_set('America/Mexico_City');
define('DEBUG_MODE', false);
define('SESSION_TIMEOUT', 3600);
?>