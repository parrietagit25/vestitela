<?php
/**
 * DIAGNÓSTICO DE SUBIDA DE IMÁGENES - VESTITELA
 * 
 * Este archivo diagnostica problemas con la subida de imágenes
 */

session_start();
require_once '../config/database.php';

// Verificar autenticación
if (!isset($_SESSION['admin_usuario_id']) || empty($_SESSION['admin_usuario_id'])) {
    die('❌ No autenticado. Inicia sesión primero.');
}

$diagnostico = [];

// 1. Verificar sesión
$diagnostico['sesion'] = [
    'admin_usuario_id' => $_SESSION['admin_usuario_id'] ?? 'NO SET',
    'session_id' => session_id(),
    'session_status' => session_status()
];

// 2. Verificar directorio de uploads
$upload_dir = '../uploads/productos/';
$diagnostico['directorio_uploads'] = [
    'ruta' => $upload_dir,
    'existe' => is_dir($upload_dir),
    'permisos' => is_dir($upload_dir) ? substr(sprintf('%o', fileperms($upload_dir)), -4) : 'N/A',
    'escribible' => is_dir($upload_dir) ? is_writable($upload_dir) : false
];

// 3. Verificar permisos del servidor web
$diagnostico['servidor_web'] = [
    'usuario_actual' => get_current_user(),
    'grupo_actual' => posix_getgrgid(posix_getegid())['name'] ?? 'N/A',
    'php_version' => PHP_VERSION,
    'max_upload_size' => ini_get('upload_max_filesize'),
    'max_post_size' => ini_get('post_max_size'),
    'memory_limit' => ini_get('memory_limit')
];

// 4. Verificar base de datos
try {
    $pdo = connectDatabase();
    if ($pdo) {
        $diagnostico['base_datos'] = [
            'conexion' => '✅ Conectado',
            'driver' => $pdo->getAttribute(PDO::ATTR_DRIVER_NAME),
            'version' => $pdo->getAttribute(PDO::ATTR_SERVER_VERSION)
        ];
        
        // Verificar tabla de imágenes
        $stmt = $pdo->query("SHOW TABLES LIKE 'imagenes_productos'");
        $diagnostico['tabla_imagenes'] = [
            'existe' => $stmt->rowCount() > 0
        ];
        
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->query("DESCRIBE imagenes_productos");
            $diagnostico['estructura_tabla'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } else {
        $diagnostico['base_datos'] = ['conexion' => '❌ Error de conexión'];
    }
} catch (Exception $e) {
    $diagnostico['base_datos'] = ['conexion' => '❌ Error: ' . $e->getMessage()];
}

// 5. Probar subida de archivo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo_prueba'])) {
    $archivo = $_FILES['archivo_prueba'];
    $diagnostico['prueba_subida'] = [
        'archivo_recibido' => true,
        'nombre' => $archivo['name'],
        'tipo' => $archivo['type'],
        'tamaño' => $archivo['size'],
        'error' => $archivo['error'],
        'error_descripcion' => getUploadErrorMessage($archivo['error']),
        'tmp_name' => $archivo['tmp_name'],
        'tmp_existe' => file_exists($archivo['tmp_name'])
    ];
    
    // Intentar mover el archivo
    if ($archivo['error'] === UPLOAD_ERR_OK) {
        $nombre_archivo = 'test_' . time() . '_' . $archivo['name'];
        $ruta_destino = $upload_dir . $nombre_archivo;
        
        $diagnostico['prueba_subida']['intento_mover'] = [
            'origen' => $archivo['tmp_name'],
            'destino' => $ruta_destino,
            'resultado' => move_uploaded_file($archivo['tmp_name'], $ruta_destino),
            'archivo_creado' => file_exists($ruta_destino)
        ];
        
        // Limpiar archivo de prueba
        if (file_exists($ruta_destino)) {
            unlink($ruta_destino);
        }
    }
}

function getUploadErrorMessage($error_code) {
    switch ($error_code) {
        case UPLOAD_ERR_OK: return 'Sin errores';
        case UPLOAD_ERR_INI_SIZE: return 'El archivo excede upload_max_filesize';
        case UPLOAD_ERR_FORM_SIZE: return 'El archivo excede MAX_FILE_SIZE';
        case UPLOAD_ERR_PARTIAL: return 'El archivo se subió parcialmente';
        case UPLOAD_ERR_NO_FILE: return 'No se subió ningún archivo';
        case UPLOAD_ERR_NO_TMP_DIR: return 'Falta la carpeta temporal';
        case UPLOAD_ERR_CANT_WRITE: return 'Error al escribir en disco';
        case UPLOAD_ERR_EXTENSION: return 'Una extensión de PHP detuvo la subida';
        default: return 'Error desconocido';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico de Subida de Imágenes - Vestitela</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome-free/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">🔍 DIAGNÓSTICO DE SUBIDA DE IMÁGENES</h1>
        
        <!-- Formulario de prueba -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📁 Probar Subida de Archivo</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="archivo_prueba" class="form-label">Selecciona un archivo de imagen:</label>
                                <input type="file" class="form-control" id="archivo_prueba" name="archivo_prueba" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Probar Subida</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Resultados del diagnóstico -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📊 Resultados del Diagnóstico</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($diagnostico as $seccion => $datos): ?>
                            <div class="mb-4">
                                <h6 class="text-primary"><?= ucfirst($seccion) ?></h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <tbody>
                                            <?php if (is_array($datos)): ?>
                                                <?php foreach ($datos as $clave => $valor): ?>
                                                    <tr>
                                                        <td><strong><?= $clave ?></strong></td>
                                                        <td>
                                                            <?php if (is_bool($valor)): ?>
                                                                <span class="badge <?= $valor ? 'bg-success' : 'bg-danger' ?>">
                                                                    <?= $valor ? '✅ Sí' : '❌ No' ?>
                                                                </span>
                                                            <?php elseif (is_array($valor)): ?>
                                                                <pre class="mb-0"><code><?= json_encode($valor, JSON_PRETTY_PRINT) ?></code></pre>
                                                            <?php else: ?>
                                                                <?= htmlspecialchars($valor) ?>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="2"><?= htmlspecialchars($datos) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recomendaciones -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>💡 Recomendaciones</h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li><strong>Permisos:</strong> El directorio uploads debe tener permisos 755 o 775</li>
                            <li><strong>Propietario:</strong> El servidor web debe poder escribir en el directorio</li>
                            <li><strong>Tamaño:</strong> Verifica que el archivo no exceda los límites del servidor</li>
                            <li><strong>Formato:</strong> Solo se permiten JPG, PNG, GIF y WEBP</li>
                            <li><strong>Sesión:</strong> Asegúrate de estar autenticado en el panel admin</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="productos.php" class="btn btn-primary">Volver a Productos</a>
                <a href="index.php" class="btn btn-outline-secondary ms-2">Panel Principal</a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
