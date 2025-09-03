<?php
/**
 * GESTIÓN DE PRODUCTOS - ADMINISTRACIÓN
 * 
 * CRUD completo para productos de Vestitela
 */

// Incluir sistema de autenticación
require_once 'auth.php';

// Requerir autenticación
requerirAutenticacion();

// Obtener datos del usuario autenticado
$usuario = obtenerUsuarioAutenticado();

// Incluir configuración de base de datos
require_once '../config/database.php';

$pdo = connectDatabase();
$mensaje = '';
$tipo_mensaje = '';

// Función para procesar imagen principal
function procesarImagenPrincipal($file, $producto_id = null) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    // Validar tipo de archivo
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowed_types)) {
        throw new Exception('Tipo de archivo no permitido. Solo se permiten: JPG, PNG, GIF, WEBP');
    }
    
    // Validar tamaño (máximo 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande. Máximo 5MB');
    }
    
    // Generar nombre único para el archivo
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'principal_' . uniqid() . '_' . time() . '.' . $extension;
    $upload_path = 'uploads/productos/' . $filename;
    $full_path = '../' . $upload_path;
    
    // Crear directorio si no existe
    if (!is_dir('../uploads/productos/')) {
        mkdir('../uploads/productos/', 0755, true);
    }
    
    // Mover archivo subido
    if (!move_uploaded_file($file['tmp_name'], $full_path)) {
        throw new Exception('Error al guardar el archivo');
    }
    
    return $upload_path;
}

// Procesar acciones
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'crear':
                try {
                    // Procesar imagen principal si se subió
                    $imagen_principal = null;
                    if (isset($_FILES['imagen_principal']) && $_FILES['imagen_principal']['error'] === UPLOAD_ERR_OK) {
                        $imagen_principal = procesarImagenPrincipal($_FILES['imagen_principal']);
                    }
                    
                    $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria, imagen_principal, stock, status, destacado, condiciones) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $_POST['nombre'],
                        $_POST['descripcion'],
                        $_POST['precio'],
                        $_POST['categoria'],
                        $imagen_principal,
                        $_POST['stock'],
                        $_POST['status'],
                        isset($_POST['destacado']) ? 1 : 0,
                        $_POST['condiciones']
                    ]);
                    
                    $mensaje = 'Producto creado exitosamente';
                    $tipo_mensaje = 'success';
                } catch (Exception $e) {
                    $mensaje = 'Error al crear producto: ' . $e->getMessage();
                    $tipo_mensaje = 'danger';
                }
                break;
                
            case 'actualizar':
                try {
                    // Procesar imagen principal si se subió
                    $imagen_principal = $_POST['imagen_actual'] ?? null; // Mantener la actual si no se sube nueva
                    if (isset($_FILES['imagen_principal']) && $_FILES['imagen_principal']['error'] === UPLOAD_ERR_OK) {
                        $imagen_principal = procesarImagenPrincipal($_FILES['imagen_principal']);
                    }
                    
                    $stmt = $pdo->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, categoria = ?, imagen_principal = ?, stock = ?, status = ?, destacado = ?, condiciones = ? WHERE id = ?");
                    $stmt->execute([
                        $_POST['nombre'],
                        $_POST['descripcion'],
                        $_POST['precio'],
                        $_POST['categoria'],
                        $imagen_principal,
                        $_POST['stock'],
                        $_POST['status'],
                        isset($_POST['destacado']) ? 1 : 0,
                        $_POST['condiciones'],
                        $_POST['id']
                    ]);
                    
                    $mensaje = 'Producto actualizado exitosamente';
                    $tipo_mensaje = 'success';
                } catch (Exception $e) {
                    $mensaje = 'Error al actualizar producto: ' . $e->getMessage();
                    $tipo_mensaje = 'danger';
                }
                break;
                
            case 'eliminar':
                try {
                    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
                    $stmt->execute([$_POST['id']]);
                    
                    $mensaje = 'Producto eliminado exitosamente';
                    $tipo_mensaje = 'success';
                } catch (Exception $e) {
                    $mensaje = 'Error al eliminar producto: ' . $e->getMessage();
                    $tipo_mensaje = 'danger';
                }
                break;
        }
    }
}

// Obtener productos
$productos = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT p.*, c.nombre as categoria_nombre FROM productos p LEFT JOIN categorias c ON p.categoria = c.nombre ORDER BY p.fecha_creacion DESC");
        $productos = $stmt->fetchAll();
    } catch (Exception $e) {
        $mensaje = 'Error al obtener productos: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}

// Obtener categorías para el formulario
$categorias = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT nombre FROM categorias WHERE activa = 1 ORDER BY nombre");
        $categorias = $stmt->fetchAll();
    } catch (Exception $e) {
        // Error silencioso
    }
}

// Obtener producto para editar
$producto_editar = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$_GET['editar']]);
        $producto_editar = $stmt->fetch();
    } catch (Exception $e) {
        $mensaje = 'Error al obtener producto: ' . $e->getMessage();
        $tipo_mensaje = 'danger';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Productos - Vestitela Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 2px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }
        
        .product-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .status-badge {
            font-size: 12px;
            padding: 4px 8px;
        }
        
        .destacado-badge {
            background: #ffc107;
            color: #000;
        }
        
        /* Estilos para el modal de imágenes */
        .modal-lg {
            max-width: 900px;
        }
        
        #galeriaImagenes .card {
            border: 1px solid #dee2e6;
            transition: all 0.3s ease;
        }
        
        #galeriaImagenes .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        #galeriaImagenes .card-img-top {
            border-bottom: 1px solid #dee2e6;
        }
        
        .formSubirImagen {
            border-right: 1px solid #dee2e6;
            padding-right: 20px;
        }
        
        /* Estilos para botones de acción */
        .btn-group-sm .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        /* Estilos para la tabla de productos */
        .table th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #495057;
        }
        
        .table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar p-3">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fas fa-tshirt fa-2x"></i>
                        </div>
                        <h5 class="mb-0">Vestitela</h5>
                        <small class="opacity-75">Administración</small>
                    </div>
                    
                    <nav class="nav flex-column">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                        <a class="nav-link active" href="productos.php">
                            <i class="fas fa-box"></i>Productos
                        </a>
                        <a class="nav-link" href="categorias.php">
                            <i class="fas fa-tags"></i>Categorías
                        </a>
                        <a class="nav-link" href="usuarios.php">
                            <i class="fas fa-users"></i>Usuarios
                        </a>
                        <a class="nav-link" href="analytics.php">
                            <i class="fas fa-chart-line"></i>Analytics
                        </a>
                        <a class="nav-link" href="configuracion.php">
                            <i class="fas fa-cog"></i>Configuración
                        </a>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-0">
                <div class="main-content">
                    <!-- Top Navbar -->
                    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom px-4 py-3">
                        <div class="container-fluid">
                            <h4 class="mb-0">Gestión de Productos</h4>
                            
                            <div class="d-flex align-items-center">
                                <a href="?action=nuevo" class="btn btn-primary me-3">
                                    <i class="fas fa-plus me-2"></i>Nuevo Producto
                                </a>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Volver
                                </a>
                            </div>
                        </div>
                    </nav>
                    
                    <!-- Content -->
                    <div class="p-4">
                        <?php if ($mensaje): ?>
                            <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
                                <?= htmlspecialchars($mensaje) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($_GET['action']) && $_GET['action'] === 'nuevo'): ?>
                            <!-- Formulario Nuevo Producto -->
                            <div class="content-card">
                                <h5 class="mb-3"><i class="fas fa-plus me-2"></i>Nuevo Producto</h5>
                                
                                <form method="POST" action="" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="crear">
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nombre" class="form-label">Nombre del Producto *</label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="categoria" class="form-label">Categoría</label>
                                            <select class="form-select" id="categoria" name="categoria">
                                                <option value="">Seleccionar categoría</option>
                                                <?php foreach ($categorias as $cat): ?>
                                                    <option value="<?= htmlspecialchars($cat['nombre']) ?>">
                                                        <?= htmlspecialchars($cat['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="descripcion" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="precio" class="form-label">Precio *</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control" id="precio" name="precio" step="0.01" min="0" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="stock" class="form-label">Stock</label>
                                            <input type="number" class="form-control" id="stock" name="stock" min="0" value="0">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="status" class="form-label">Estado</label>
                                            <select class="form-select" id="status" name="status">
                                                <option value="activo">Activo</option>
                                                <option value="inactivo">Inactivo</option>
                                                <option value="agotado">Agotado</option>
                                                <option value="borrador">Borrador</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="condiciones" class="form-label">Condiciones</label>
                                        <textarea class="form-control" id="condiciones" name="condiciones" rows="2" placeholder="Condiciones especiales del producto..."></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="imagen_principal" class="form-label">Imagen Principal</label>
                                            <input type="file" class="form-control" id="imagen_principal" name="imagen_principal" 
                                                   accept="image/*">
                                            <small class="text-muted">Selecciona la imagen principal del producto</small>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Galería de Imágenes</label>
                                            <div class="d-grid">
                                                <button type="button" class="btn btn-outline-primary" onclick="abrirGestionImagenes()">
                                                    <i class="fas fa-images me-2"></i>Gestionar Galería
                                                </button>
                                            </div>
                                            <small class="text-muted">Subir múltiples imágenes para el producto</small>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="destacado" name="destacado">
                                            <label class="form-check-label" for="destacado">
                                                Producto Destacado
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Guardar Producto
                                        </button>
                                        <a href="productos.php" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Cancelar
                                        </a>
                                    </div>
                                </form>
                            </div>
                            
                        <?php elseif ($producto_editar): ?>
                            <!-- Formulario Editar Producto -->
                            <div class="content-card">
                                <h5 class="mb-3"><i class="fas fa-edit me-2"></i>Editar Producto</h5>
                                
                                <form method="POST" action="" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="actualizar">
                                    <input type="hidden" name="id" value="<?= $producto_editar['id'] ?>">
                                    <input type="hidden" name="imagen_actual" value="<?= htmlspecialchars($producto_editar['imagen_principal'] ?? '') ?>">
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nombre" class="form-label">Nombre del Producto *</label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                                   value="<?= htmlspecialchars($producto_editar['nombre']) ?>" required>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label for="categoria" class="form-label">Categoría</label>
                                            <select class="form-select" id="categoria" name="categoria">
                                                <option value="">Seleccionar categoría</option>
                                                <?php foreach ($categorias as $cat): ?>
                                                    <option value="<?= htmlspecialchars($cat['nombre']) ?>" 
                                                            <?= $cat['nombre'] === $producto_editar['categoria'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($cat['nombre']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="descripcion" class="form-label">Descripción</label>
                                        <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($producto_editar['descripcion']) ?></textarea>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <label for="precio" class="form-label">Precio *</label>
                                            <div class="input-group">
                                                <span class="input-group-text">$</span>
                                                <input type="number" class="form-control" id="precio" name="precio" 
                                                       step="0.01" min="0" value="<?= $producto_editar['precio'] ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="stock" class="form-label">Stock</label>
                                            <input type="number" class="form-control" id="stock" name="stock" 
                                                   min="0" value="<?= $producto_editar['stock'] ?>">
                                        </div>
                                        
                                        <div class="col-md-4 mb-3">
                                            <label for="status" class="form-label">Estado</label>
                                            <select class="form-select" id="status" name="status">
                                                <option value="activo" <?= $producto_editar['status'] === 'activo' ? 'selected' : '' ?>>Activo</option>
                                                <option value="inactivo" <?= $producto_editar['status'] === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                                                <option value="agotado" <?= $producto_editar['status'] === 'agotado' ? 'selected' : '' ?>>Agotado</option>
                                                <option value="borrador" <?= $producto_editar['status'] === 'borrador' ? 'selected' : '' ?>>Borrador</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="imagen_principal" class="form-label">Imagen Principal</label>
                                            <input type="file" class="form-control" id="imagen_principal" name="imagen_principal" 
                                                   accept="image/*">
                                            <small class="text-muted">Selecciona la imagen principal del producto</small>
                                            <?php if ($producto_editar['imagen_principal']): ?>
                                                <div class="mt-2">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <img src="../<?= htmlspecialchars($producto_editar['imagen_principal']) ?>" 
                                                             alt="Imagen actual" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                                        <div>
                                                            <small class="text-muted">Imagen actual</small>
                                                            <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="eliminarImagenPrincipal()">
                                                                <i class="fas fa-trash"></i> Eliminar
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Galería de Imágenes</label>
                                            <div class="d-grid">
                                                <button type="button" class="btn btn-outline-primary" onclick="abrirGestionImagenes(<?= $producto_editar['id'] ?>)">
                                                    <i class="fas fa-images me-2"></i>Gestionar Galería
                                                </button>
                                            </div>
                                            <small class="text-muted">Subir múltiples imágenes para el producto</small>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="condiciones" class="form-label">Condiciones</label>
                                        <textarea class="form-control" id="condiciones" name="condiciones" rows="2"><?= htmlspecialchars($producto_editar['condiciones']) ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="destacado" name="destacado" 
                                                   <?= $producto_editar['destacado'] ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="destacado">
                                                Producto Destacado
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Actualizar Producto
                                        </button>
                                        <a href="productos.php" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Cancelar
                                        </a>
                                    </div>
                                </form>
                            </div>
                            
                        <?php else: ?>
                            <!-- Lista de Productos -->
                            <div class="content-card">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0"><i class="fas fa-box me-2"></i>Productos (<?= count($productos) ?>)</h5>
                                    <a href="?action=nuevo" class="btn btn-primary">
                                        <i class="fas fa-plus me-2"></i>Nuevo Producto
                                    </a>
                                </div>
                                
                                <?php if (empty($productos)): ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No hay productos registrados</h5>
                                        <p class="text-muted">Comienza agregando tu primer producto</p>
                                        <a href="?action=nuevo" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>Agregar Producto
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Imagen</th>
                                                    <th>Nombre</th>
                                                    <th>Categoría</th>
                                                    <th>Precio</th>
                                                    <th>Stock</th>
                                                    <th>Estado</th>
                                                    <th>Destacado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($productos as $producto): ?>
                                                    <tr>
                                                        <td>
                                                            <?php if ($producto['imagen_principal']): ?>
                                                                <img src="<?= htmlspecialchars('../'.$producto['imagen_principal']) ?>" 
                                                                     alt="<?= htmlspecialchars($producto['nombre']) ?>" 
                                                                     class="product-image">
                                                            <?php else: ?>
                                                                <div class="product-image bg-light d-flex align-items-center justify-content-center">
                                                                    <i class="fas fa-image text-muted"></i>
                                                                </div>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <div class="fw-bold"><?= htmlspecialchars($producto['nombre']) ?></div>
                                                            <small class="text-muted">
                                                                <?= htmlspecialchars(substr($producto['descripcion'], 0, 50)) ?>...
                                                            </small>
                                                        </td>
                                                        <td>
                                                            <?php if ($producto['categoria_nombre']): ?>
                                                                <span class="badge bg-info"><?= htmlspecialchars($producto['categoria_nombre']) ?></span>
                                                            <?php else: ?>
                                                                <span class="text-muted">Sin categoría</span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <span class="fw-bold text-success">$<?= number_format($producto['precio'], 2) ?></span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-<?= $producto['stock'] > 0 ? 'success' : 'danger' ?>">
                                                                <?= $producto['stock'] ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $status_colors = [
                                                                'activo' => 'success',
                                                                'inactivo' => 'secondary',
                                                                'agotado' => 'danger',
                                                                'borrador' => 'warning'
                                                            ];
                                                            $status_color = $status_colors[$producto['status']] ?? 'secondary';
                                                            ?>
                                                            <span class="badge bg-<?= $status_color ?> status-badge">
                                                                <?= ucfirst($producto['status']) ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <?php if ($producto['destacado']): ?>
                                                                <span class="badge destacado-badge">
                                                                    <i class="fas fa-star me-1"></i>Destacado
                                                                </span>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group btn-group-sm">
                                                                <a href="?editar=<?= $producto['id'] ?>" 
                                                                   class="btn btn-outline-primary" title="Editar">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <button type="button" class="btn btn-outline-info" 
                                                                        onclick="abrirGestionImagenes(<?= $producto['id'] ?>)" 
                                                                        title="Gestionar Imágenes">
                                                                    <i class="fas fa-images"></i>
                                                                </button>
                                                                <button type="button" class="btn btn-outline-danger" 
                                                                        onclick="confirmarEliminar(<?= $producto['id'] ?>, '<?= htmlspecialchars($producto['nombre']) ?>')" 
                                                                        title="Eliminar">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function confirmarEliminar(id, nombre) {
            if (confirm(`¿Estás seguro de que quieres eliminar el producto "${nombre}"?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="eliminar">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        function eliminarImagenPrincipal() {
            if (confirm('¿Estás seguro de que quieres eliminar la imagen principal?')) {
                // Limpiar el campo de imagen actual
                document.querySelector('input[name="imagen_actual"]').value = '';
                // Limpiar la vista previa
                const previewContainer = document.querySelector('input[name="imagen_actual"]').closest('.mb-3').querySelector('.d-flex');
                if (previewContainer) {
                    previewContainer.remove();
                }
                // Mostrar mensaje
                alert('Imagen principal eliminada. Recuerda guardar el producto para confirmar los cambios.');
            }
        }
    </script>

    <!-- Modal para gestionar imágenes -->
    <div class="modal fade" id="modalImagenes" tabindex="-1" aria-labelledby="modalImagenesLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalImagenesLabel">
                        <i class="fas fa-images me-2"></i>Gestión de Imágenes del Producto
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>Subir Nueva Imagen</h6>
                            <form id="formSubirImagen" enctype="multipart/form-data">
                                <input type="hidden" id="producto_id_imagen" name="producto_id">
                                
                                <div class="mb-3">
                                    <label for="imagen" class="form-label">Seleccionar Imagen</label>
                                    <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*" required>
                                    <small class="text-muted">Formatos: JPG, PNG, GIF, WEBP. Máximo 5MB</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="tipo_imagen" class="form-label">Tipo de Imagen</label>
                                    <select class="form-select" id="tipo_imagen" name="tipo">
                                        <option value="secundaria">Secundaria</option>
                                        <option value="principal">Principal</option>
                                        <option value="galeria">Galería</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="orden_imagen" class="form-label">Orden</label>
                                    <input type="number" class="form-control" id="orden_imagen" name="orden" value="0" min="0">
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload me-2"></i>Subir Imagen
                                </button>
                            </form>
                        </div>
                        
                        <div class="col-md-6">
                            <h6>Imágenes Actuales</h6>
                            <div id="galeriaImagenes" class="row g-2">
                                <!-- Las imágenes se cargarán aquí dinámicamente -->
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let productoActualId = null;
        
        function abrirGestionImagenes(productoId = null) {
            productoActualId = productoId;
            document.getElementById('producto_id_imagen').value = productoId || '';
            
            if (productoId) {
                cargarImagenesProducto(productoId);
            } else {
                document.getElementById('galeriaImagenes').innerHTML = '<p class="text-muted">Guarda el producto primero para poder subir imágenes</p>';
            }
            
            const modal = new bootstrap.Modal(document.getElementById('modalImagenes'));
            modal.show();
        }
        
        function cargarImagenesProducto(productoId) {
            fetch(`get_images.php?producto_id=${productoId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        mostrarImagenes(data.images);
                    } else {
                        document.getElementById('galeriaImagenes').innerHTML = '<p class="text-muted">No hay imágenes para este producto</p>';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('galeriaImagenes').innerHTML = '<p class="text-danger">Error al cargar imágenes</p>';
                });
        }
        
        function mostrarImagenes(imagenes) {
            const galeria = document.getElementById('galeriaImagenes');
            galeria.innerHTML = '';
            
            imagenes.forEach(imagen => {
                const col = document.createElement('div');
                col.className = 'col-6';
                col.innerHTML = `
                    <div class="card">
                        <img src="../${imagen.imagen_url}" class="card-img-top" alt="Imagen del producto" style="height: 120px; object-fit: cover;">
                        <div class="card-body p-2">
                            <small class="text-muted">${imagen.tipo}</small>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-danger" onclick="eliminarImagen(${imagen.id})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                galeria.appendChild(col);
            });
        }
        
        function eliminarImagen(imagenId) {
            if (confirm('¿Estás seguro de que quieres eliminar esta imagen?')) {
                const formData = new FormData();
                formData.append('imagen_id', imagenId);
                
                fetch('delete_image.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        if (productoActualId) {
                            cargarImagenesProducto(productoActualId);
                        }
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar la imagen');
                });
            }
        }
        
        // Manejar envío del formulario de subida
        document.getElementById('formSubirImagen').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!productoActualId) {
                alert('Debes guardar el producto primero');
                return;
            }
            
            const formData = new FormData(this);
            
            fetch('upload_image.php', {
                method: 'POST',
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                
                if (!response.ok) {
                    if (response.status === 401) {
                        throw new Error('No autorizado. Por favor, inicia sesión nuevamente.');
                    } else if (response.status === 403) {
                        throw new Error('Acceso denegado.');
                    } else if (response.status === 500) {
                        throw new Error('Error interno del servidor.');
                    } else {
                        throw new Error(`Error HTTP: ${response.status}`);
                    }
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    alert('Imagen subida exitosamente');
                    this.reset();
                    if (productoActualId) {
                        cargarImagenesProducto(productoActualId);
                    }
                } else {
                    alert('Error: ' + (data.message || 'Error desconocido'));
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                alert('Error al subir la imagen: ' + error.message);
            });
        });
    </script>
</body>
</html>
