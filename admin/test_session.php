<?php
/**
 * PRUEBA DE SESIÓN - ADMINISTRACIÓN
 * 
 * Este archivo verifica que la sesión se mantenga correctamente
 */

session_start();

echo "<h2>🧪 PRUEBA DE SESIÓN ADMINISTRATIVA</h2>";

echo "<h3>📊 DATOS DE SESIÓN:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<h3>🔐 VERIFICACIÓN DE AUTENTICACIÓN:</h3>";

if (isset($_SESSION['admin_usuario_id']) && !empty($_SESSION['admin_usuario_id'])) {
    echo "✅ Usuario autenticado: ID " . $_SESSION['admin_usuario_id'] . "<br>";
    echo "✅ Nombre: " . ($_SESSION['admin_usuario_nombre'] ?? 'N/A') . "<br>";
    echo "✅ Login: " . ($_SESSION['admin_usuario_login'] ?? 'N/A') . "<br>";
} else {
    echo "❌ Usuario NO autenticado<br>";
    echo "❌ admin_usuario_id: " . ($_SESSION['admin_usuario_id'] ?? 'NO SET') . "<br>";
}

echo "<h3>🌐 INFORMACIÓN DEL SERVIDOR:</h3>";
echo "Session ID: " . session_id() . "<br>";
echo "Session Name: " . session_name() . "<br>";
echo "Session Save Path: " . session_save_path() . "<br>";
echo "Session Status: " . (session_status() === PHP_SESSION_ACTIVE ? 'ACTIVA' : 'INACTIVA') . "<br>";

echo "<h3>📁 ARCHIVOS DE SESIÓN:</h3>";
$session_files = glob(session_save_path() . '/sess_*');
echo "Total archivos de sesión: " . count($session_files) . "<br>";
if (count($session_files) > 0) {
    echo "Archivos encontrados:<br>";
    foreach (array_slice($session_files, 0, 5) as $file) {
        echo "- " . basename($file) . " (" . date('Y-m-d H:i:s', filemtime($file)) . ")<br>";
    }
}

echo "<hr>";
echo "<h3>🎯 PRÓXIMOS PASOS:</h3>";
echo "1. Si la sesión está activa, ve a: <a href='productos.php'>productos.php</a><br>";
echo "2. Si la sesión NO está activa, ve a: <a href='login.php'>login.php</a><br>";
echo "3. Después de hacer login, regresa aquí para verificar<br>";
?>
