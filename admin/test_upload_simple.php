<?php
/**
 * PRUEBA SIMPLE DE SUBIDA DE IMÁGENES - VESTITELA
 * 
 * Este archivo prueba la subida básica de imágenes
 */

session_start();
require_once '../config/database.php';

// Verificar autenticación
if (!isset($_SESSION['admin_usuario_id']) || empty($_SESSION['admin_usuario_id'])) {
    die('❌ No autenticado. Inicia sesión primero.');
}

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['imagen'])) {
    $archivo = $_FILES['imagen'];
    
    // Verificar si hay errores
    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        $error = 'Error en la subida: ' . $archivo['error'];
    } else {
        // Verificar tipo de archivo
        $tipos_permitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($archivo['type'], $tipos_permitidos)) {
            $error = 'Tipo de archivo no permitido. Solo se permiten: JPG, PNG, GIF, WEBP';
        } else {
            // Verificar tamaño (máximo 5MB)
            if ($archivo['size'] > 5 * 1024 * 1024) {
                $error = 'El archivo es demasiado grande. Máximo 5MB';
            } else {
                // Generar nombre único
                $extension = pathinfo($archivo['name'], PATHINFO_EXTENSION);
                $nombre_archivo = 'test_' . uniqid() . '_' . time() . '.' . $extension;
                $ruta_destino = '../uploads/productos/' . $nombre_archivo;
                
                // Crear directorio si no existe
                if (!is_dir('../uploads/productos/')) {
                    mkdir('../uploads/productos/', 0755, true);
                }
                
                // Intentar mover el archivo
                if (move_uploaded_file($archivo['tmp_name'], $ruta_destino)) {
                    $mensaje = "✅ Imagen subida exitosamente: $nombre_archivo";
                    
                    // Mostrar información del archivo
                    $info_archivo = [
                        'nombre_original' => $archivo['name'],
                        'nombre_guardado' => $nombre_archivo,
                        'tipo' => $archivo['type'],
                        'tamaño' => number_format($archivo['size'] / 1024, 2) . ' KB',
                        'ruta' => $ruta_destino,
                        'existe' => file_exists($ruta_destino),
                        'permisos' => substr(sprintf('%o', fileperms($ruta_destino)), -4)
                    ];
                } else {
                    $error = 'Error al mover el archivo subido';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Simple de Subida - Vestitela</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome-free/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">📁 PRUEBA SIMPLE DE SUBIDA DE IMÁGENES</h1>
        
        <!-- Formulario de subida -->
        <div class="row mb-4">
            <div class="col-md-6 mx-auto">
                <div class="card">
                    <div class="card-header">
                        <h5>📤 Subir Imagen de Prueba</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="imagen" class="form-label">Selecciona una imagen:</label>
                                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
                                <div class="form-text">Formatos permitidos: JPG, PNG, GIF, WEBP. Máximo 5MB.</div>
                            </div>
                            <button type="submit" class="btn btn-primary">Subir Imagen</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Mensajes -->
        <?php if ($mensaje): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-success">
                        <h6>✅ Éxito</h6>
                        <p class="mb-0"><?= htmlspecialchars($mensaje) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="alert alert-danger">
                        <h6>❌ Error</h6>
                        <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Información del archivo subido -->
        <?php if (isset($info_archivo)): ?>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>📊 Información del Archivo Subido</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered">
                                    <tbody>
                                        <?php foreach ($info_archivo as $clave => $valor): ?>
                                            <tr>
                                                <td><strong><?= ucfirst(str_replace('_', ' ', $clave)) ?></strong></td>
                                                <td>
                                                    <?php if (is_bool($valor)): ?>
                                                        <span class="badge <?= $valor ? 'bg-success' : 'bg-danger' ?>">
                                                            <?= $valor ? 'Sí' : 'No' ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <?= htmlspecialchars($valor) ?>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Vista previa de la imagen -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>🖼️ Vista Previa</h5>
                        </div>
                        <div class="card-body text-center">
                            <img src="../uploads/productos/<?= htmlspecialchars($nombre_archivo) ?>" 
                                 class="img-fluid" 
                                 style="max-height: 300px; max-width: 100%;" 
                                 alt="Imagen subida">
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Información del sistema -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>⚙️ Información del Sistema</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>📁 Directorio de Uploads</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Ruta:</strong> ../uploads/productos/</li>
                                    <li><strong>Existe:</strong> 
                                        <span class="badge <?= is_dir('../uploads/productos/') ? 'bg-success' : 'bg-danger' ?>">
                                            <?= is_dir('../uploads/productos/') ? 'Sí' : 'No' ?>
                                        </span>
                                    </li>
                                    <li><strong>Permisos:</strong> 
                                        <?= is_dir('../uploads/productos/') ? substr(sprintf('%o', fileperms('../uploads/productos/')), -4) : 'N/A' ?>
                                    </li>
                                    <li><strong>Escribible:</strong> 
                                        <span class="badge <?= is_dir('../uploads/productos/') && is_writable('../uploads/productos/') ? 'bg-success' : 'bg-danger' ?>">
                                            <?= is_dir('../uploads/productos/') && is_writable('../uploads/productos/') ? 'Sí' : 'No' ?>
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>🔧 Configuración PHP</h6>
                                <ul class="list-unstyled">
                                    <li><strong>upload_max_filesize:</strong> <?= ini_get('upload_max_filesize') ?></li>
                                    <li><strong>post_max_size:</strong> <?= ini_get('post_max_size') ?></li>
                                    <li><strong>memory_limit:</strong> <?= ini_get('memory_limit') ?></li>
                                    <li><strong>max_execution_time:</strong> <?= ini_get('max_execution_time') ?>s</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="productos.php" class="btn btn-primary">Volver a Productos</a>
                <a href="test_upload_diagnostico.php" class="btn btn-outline-info ms-2">Diagnóstico Completo</a>
                <a href="index.php" class="btn btn-outline-secondary ms-2">Panel Principal</a>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
