<?php
// diagnostico.php - Verificar configuración del servidor
// ELIMINAR ESTE ARCHIVO DESPUÉS DE LA INSTALACIÓN

$diagnostico = [];
$errores = [];
$warnings = [];

// Verificar versión de PHP
$phpVersion = phpversion();
$diagnostico['PHP'] = $phpVersion;
if (version_compare($phpVersion, '7.4.0', '<')) {
    $errores[] = "PHP version $phpVersion es muy antigua. Se requiere PHP 7.4 o superior.";
} elseif (version_compare($phpVersion, '8.0.0', '<')) {
    $warnings[] = "PHP version $phpVersion funciona pero se recomienda PHP 8.0 o superior.";
}

// Verificar extensiones de PHP
$extensionesRequeridas = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'session'];
foreach ($extensionesRequeridas as $ext) {
    if (extension_loaded($ext)) {
        $diagnostico["Extensión $ext"] = '✓ Instalada';
    } else {
        $errores[] = "Extensión PHP '$ext' no está instalada";
    }
}

// Verificar permisos de archivos
$archivosEscritura = ['public/uploads', 'logs'];
foreach ($archivosEscritura as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    
    if (is_writable($dir)) {
        $diagnostico["Permisos $dir"] = '✓ Escribible';
    } else {
        $errores[] = "Directorio '$dir' no tiene permisos de escritura";
    }
}

// Verificar archivo de configuración
if (file_exists('config.php')) {
    $diagnostico['Archivo config.php'] = '✓ Existe';
    
    // Probar conexión a base de datos
    try {
        require_once 'config.php';
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $diagnostico['Conexión BD'] = '✓ Exitosa';
        
        // Verificar tablas
        $stmt = $pdo->query("SHOW TABLES");
        $tablas = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $diagnostico['Tablas en BD'] = count($tablas) . ' encontradas';
        
        if (count($tablas) < 5) {
            $warnings[] = "Solo " . count($tablas) . " tablas encontradas. ¿Importaste database_complete.sql?";
        }
        
    } catch (Exception $e) {
        $errores[] = "Error de conexión a BD: " . $e->getMessage();
    }
} else {
    $errores[] = "Archivo config.php no encontrado";
}

// Verificar mod_rewrite (si está disponible)
if (function_exists('apache_get_modules')) {
    $modulos = apache_get_modules();
    if (in_array('mod_rewrite', $modulos)) {
        $diagnostico['mod_rewrite'] = '✓ Disponible';
    } else {
        $warnings[] = "mod_rewrite no está habilitado (URLs amigables no funcionarán)";
    }
}

// Verificar configuración de sesiones
if (session_status() === PHP_SESSION_DISABLED) {
    $errores[] = "Las sesiones de PHP están deshabilitadas";
} else {
    $diagnostico['Sesiones PHP'] = '✓ Habilitadas';
}

// Verificar límites de PHP
$diagnostico['memory_limit'] = ini_get('memory_limit');
$diagnostico['upload_max_filesize'] = ini_get('upload_max_filesize');
$diagnostico['post_max_size'] = ini_get('post_max_size');
$diagnostico['max_execution_time'] = ini_get('max_execution_time');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico del Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .status-ok { color: #28a745; }
        .status-warning { color: #ffc107; }
        .status-error { color: #dc3545; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">
                            <i class="fas fa-stethoscope"></i>
                            Diagnóstico del Sistema de Impresión
                        </h3>
                    </div>
                    <div class="card-body">
                        
                        <?php if (!empty($errores)): ?>
                        <div class="alert alert-danger">
                            <h5><i class="fas fa-exclamation-circle"></i> Errores Críticos</h5>
                            <ul class="mb-0">
                                <?php foreach ($errores as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($warnings)): ?>
                        <div class="alert alert-warning">
                            <h5><i class="fas fa-exclamation-triangle"></i> Advertencias</h5>
                            <ul class="mb-0">
                                <?php foreach ($warnings as $warning): ?>
                                    <li><?= htmlspecialchars($warning) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <?php endif; ?>

                        <h5>Configuración del Servidor</h5>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Componente</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($diagnostico as $item => $valor): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item) ?></td>
                                        <td>
                                            <?php if (strpos($valor, '✓') !== false): ?>
                                                <span class="status-ok"><?= htmlspecialchars($valor) ?></span>
                                            <?php else: ?>
                                                <?= htmlspecialchars($valor) ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-6">
                                <h6>Información del Servidor</h6>
                                <ul class="list-unstyled small">
                                    <li><strong>Servidor:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?? 'N/A' ?></li>
                                    <li><strong>SO:</strong> <?= php_uname('s') . ' ' . php_uname('r') ?></li>
                                    <li><strong>Fecha/Hora:</strong> <?= date('Y-m-d H:i:s') ?></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Rutas del Sistema</h6>
                                <ul class="list-unstyled small">
                                    <li><strong>Document Root:</strong> <?= $_SERVER['DOCUMENT_ROOT'] ?? 'N/A' ?></li>
                                    <li><strong>Script Actual:</strong> <?= __FILE__ ?></li>
                                    <li><strong>Directorio:</strong> <?= __DIR__ ?></li>
                                </ul>
                            </div>
                        </div>

                        <?php if (empty($errores)): ?>
                        <div class="alert alert-success mt-3">
                            <h5><i class="fas fa-check-circle"></i> ¡Sistema Listo!</h5>
                            <p class="mb-2">El servidor cumple con todos los requisitos básicos.</p>
                            <a href="index.php" class="btn btn-success">
                                <i class="fas fa-rocket"></i> Ir al Sistema
                            </a>
                        </div>
                        <?php else: ?>
                        <div class="alert alert-danger mt-3">
                            <h5><i class="fas fa-times-circle"></i> Errores Encontrados</h5>
                            <p class="mb-0">Soluciona los errores mostrados arriba antes de continuar.</p>
                        </div>
                        <?php endif; ?>

                        <div class="mt-4 p-3 bg-light rounded">
                            <h6>Soluciones Comunes:</h6>
                            <ul class="small mb-0">
                                <li><strong>Error 500:</strong> Revisa el archivo .htaccess o usa la versión mínima</li>
                                <li><strong>Conexión BD:</strong> Verifica datos en config.php</li>
                                <li><strong>Permisos:</strong> <code>chmod 755 public/uploads</code></li>
                                <li><strong>Extensiones:</strong> Instala extensiones PHP faltantes</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <small class="text-muted">
                        ⚠️ <strong>Elimina este archivo (diagnostico.php) después de la instalación</strong>
                    </small>
                </div>
            </div>
        </div>
    </div>
</body>
</html>