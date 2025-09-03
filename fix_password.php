<?php
// fix_password.php - Corregir hash de contraseña
// ELIMINAR ESTE ARCHIVO DESPUÉS DE USARLO

echo "<h2>🔧 Corrección de Contraseña del Sistema</h2>";

// Generar el hash correcto para 'admin123'
$password = 'admin123';
$correctHash = password_hash($password, PASSWORD_DEFAULT);

echo "<h3>📋 Información:</h3>";
echo "<p><strong>Contraseña:</strong> $password</p>";
echo "<p><strong>Hash correcto:</strong> $correctHash</p>";

// Verificar que el hash funciona
if (password_verify($password, $correctHash)) {
    echo "<p style='color: green;'>✅ El hash es válido</p>";
} else {
    echo "<p style='color: red;'>❌ Error en el hash</p>";
}

echo "<hr>";
echo "<h3>🔧 Soluciones:</h3>";

echo "<h4>Opción 1: Script SQL para actualizar la contraseña</h4>";
echo "<textarea style='width: 100%; height: 100px; font-family: monospace;'>";
echo "UPDATE users SET password = '$correctHash' WHERE username = 'admin';";
echo "</textarea>";

echo "<h4>Opción 2: Conectar y actualizar automáticamente</h4>";

// Intentar conectar y actualizar automáticamente
if (file_exists('config.php')) {
    try {
        require_once 'config.php';
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        
        // Actualizar la contraseña
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
        $result = $stmt->execute([$correctHash]);
        
        if ($result) {
            echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 4px; margin: 10px 0;'>";
            echo "<strong>✅ ¡Contraseña actualizada exitosamente!</strong><br>";
            echo "Ahora puedes hacer login con:<br>";
            echo "<strong>Usuario:</strong> admin<br>";
            echo "<strong>Contraseña:</strong> admin123";
            echo "</div>";
            
            // Verificar que se actualizó correctamente
            $checkStmt = $pdo->prepare("SELECT password FROM users WHERE username = 'admin'");
            $checkStmt->execute();
            $savedHash = $checkStmt->fetchColumn();
            
            if (password_verify('admin123', $savedHash)) {
                echo "<p style='color: green;'>✅ Verificación: La contraseña se guardó correctamente</p>";
            } else {
                echo "<p style='color: red;'>❌ Error: La contraseña no se verificó correctamente</p>";
            }
            
        } else {
            echo "<p style='color: red;'>❌ Error al actualizar la contraseña</p>";
        }
        
    } catch (Exception $e) {
        echo "<div style='background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 4px; margin: 10px 0;'>";
        echo "<strong>Error de conexión:</strong><br>";
        echo $e->getMessage();
        echo "</div>";
        
        echo "<h4>📝 Ejecuta este SQL manualmente en tu base de datos:</h4>";
        echo "<pre style='background: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; border-radius: 4px;'>";
        echo "UPDATE users SET password = '$correctHash' WHERE username = 'admin';";
        echo "</pre>";
    }
} else {
    echo "<div style='background: #fff3cd; border: 1px solid #ffeaa7; color: #856404; padding: 15px; border-radius: 4px; margin: 10px 0;'>";
    echo "<strong>⚠️ Archivo config.php no encontrado</strong><br>";
    echo "Ejecuta este SQL manualmente en tu base de datos:";
    echo "</div>";
    
    echo "<pre style='background: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; border-radius: 4px;'>";
    echo "UPDATE users SET password = '$correctHash' WHERE username = 'admin';";
    echo "</pre>";
}

echo "<hr>";
echo "<h3>🔍 Otros usuarios del sistema:</h3>";

if (isset($pdo)) {
    try {
        $stmt = $pdo->query("SELECT id, username, full_name, role, active FROM users");
        $users = $stmt->fetchAll();
        
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
        echo "<tr><th>ID</th><th>Usuario</th><th>Nombre</th><th>Rol</th><th>Activo</th></tr>";
        
        foreach ($users as $user) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['full_name'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "<td>" . ($user['active'] ? 'Sí' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
    } catch (Exception $e) {
        echo "<p>Error al obtener usuarios: " . $e->getMessage() . "</p>";
    }
}

echo "<hr>";
echo "<div style='background: #e2e3e5; border: 1px solid #d6d8db; color: #383d41; padding: 15px; border-radius: 4px; margin: 10px 0;'>";
echo "<strong>🗑️ IMPORTANTE:</strong> Elimina este archivo (fix_password.php) después de resolver el problema por seguridad.";
echo "</div>";

echo "<div style='margin-top: 20px;'>";
echo "<a href='index.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;'>🚀 Probar Login</a>";
echo "</div>";
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    background: #f8f9fa;
}

h2, h3, h4 {
    color: #333;
}

pre {
    font-family: 'Courier New', monospace;
    overflow-x: auto;
}

table {
    margin: 10px 0;
}

th, td {
    padding: 8px 12px;
    text-align: left;
    border: 1px solid #ddd;
}

th {
    background-color: #f8f9fa;
    font-weight: bold;
}
</style>