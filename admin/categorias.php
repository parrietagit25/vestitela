<?php
/**
 * MÓDULO DE GESTIÓN DE CATEGORÍAS
 * 
 * Permite crear, editar, eliminar y gestionar categorías de productos
 */

require_once 'auth.php';
requerirAutenticacion();
$usuario = obtenerUsuarioAutenticado();

require_once '../config/database.php';
$pdo = connectDatabase();

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    
    switch ($accion) {
        case 'crear':
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $imagen = trim($_POST['imagen'] ?? '');
            $orden = (int)($_POST['orden'] ?? 0);
            $activa = isset($_POST['activa']) ? 1 : 0;
            
            if (!empty($nombre)) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO categorias (nombre, descripcion, imagen, orden, activa, fecha_creacion) VALUES (?, ?, ?, ?, ?, NOW())");
                    $stmt->execute([$nombre, $descripcion, $imagen, $orden, $activa]);
                    $mensaje = "Categoría creada exitosamente";
                    $tipo_mensaje = "success";
                } catch (Exception $e) {
                    $mensaje = "Error creando categoría: " . $e->getMessage();
                    $tipo_mensaje = "danger";
                }
            } else {
                $mensaje = "El nombre de la categoría es obligatorio";
                $tipo_mensaje = "warning";
            }
            break;
            
        case 'actualizar':
            $id = $_POST['id'] ?? 0;
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $imagen = trim($_POST['imagen'] ?? '');
            $orden = (int)($_POST['orden'] ?? 0);
            $activa = isset($_POST['activa']) ? 1 : 0;
            
            if ($id && !empty($nombre)) {
                try {
                    $stmt = $pdo->prepare("UPDATE categorias SET nombre = ?, descripcion = ?, imagen = ?, orden = ?, activa = ? WHERE id = ?");
                    $stmt->execute([$nombre, $descripcion, $imagen, $orden, $activa, $id]);
                    $mensaje = "Categoría actualizada exitosamente";
                    $tipo_mensaje = "success";
                } catch (Exception $e) {
                    $mensaje = "Error actualizando categoría: " . $e->getMessage();
                    $tipo_mensaje = "danger";
                }
            } else {
                $mensaje = "Datos incompletos para actualizar";
                $tipo_mensaje = "warning";
            }
            break;
            
        case 'eliminar':
            $id = $_POST['id'] ?? 0;
            
            if ($id) {
                try {
                    // Por ahora permitir eliminar sin verificar productos
                    // TODO: Implementar verificación cuando se cree la relación
                    $stmt = $pdo->prepare("DELETE FROM categorias WHERE id = ?");
                    $stmt->execute([$id]);
                    $mensaje = "Categoría eliminada exitosamente";
                    $tipo_mensaje = "success";
                } catch (Exception $e) {
                    $mensaje = "Error eliminando categoría: " . $e->getMessage();
                    $tipo_mensaje = "danger";
                }
            }
            break;
            
        case 'cambiar_estado':
            $id = $_POST['id'] ?? 0;
            $nuevo_estado = $_POST['nuevo_estado'] ?? '';
            
            if ($id && $nuevo_estado !== '') {
                try {
                    $estado_booleano = ($nuevo_estado == 1) ? 1 : 0;
                    $stmt = $pdo->prepare("UPDATE categorias SET activa = ? WHERE id = ?");
                    $stmt->execute([$estado_booleano, $id]);
                    $mensaje = "Estado de la categoría actualizado exitosamente";
                    $tipo_mensaje = "success";
                } catch (Exception $e) {
                    $mensaje = "Error actualizando estado: " . $e->getMessage();
                    $tipo_mensaje = "danger";
                }
            }
            break;
    }
}

// Obtener categorías
$categorias = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT 
                c.*,
                0 as total_productos
            FROM categorias c
            ORDER BY c.orden ASC, c.nombre ASC
        ");
        $categorias = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo categorías: " . $e->getMessage());
    }
}

// Obtener categoría para editar
$categoria_editar = null;
if (isset($_GET['editar']) && $_GET['editar']) {
    $id_editar = $_GET['editar'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([$id_editar]);
        $categoria_editar = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Error obteniendo categoría para editar: " . $e->getMessage());
    }
}

// Calcular estadísticas
$total_categorias = count($categorias);
$categorias_activas = count(array_filter($categorias, function($c) { return $c['activa'] == 1; }));
$categorias_con_productos = 0; // Por ahora no hay relación
$categorias_sin_productos = $total_categorias;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Categorías - Vestitela Admin</title>
    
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
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            border: none;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin-bottom: 15px;
        }
        
        .stats-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stats-label {
            color: #6c757d;
            font-size: 14px;
            font-weight: 500;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 20px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        
        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
        }
        
        .table th {
            background: #f8f9fa;
            border: none;
            font-weight: 600;
            color: #495057;
            padding: 15px;
        }
        
        .table td {
            padding: 15px;
            vertical-align: middle;
        }
        
        .btn-action {
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .btn-action:hover {
            transform: translateY(-2px);
        }
        
        .badge-status {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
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
                        <a class="nav-link" href="productos.php">
                            <i class="fas fa-box"></i>Productos
                        </a>
                        <a class="nav-link active" href="categorias.php">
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
                            <h4 class="mb-0">
                                <i class="fas fa-tags me-2"></i>Gestión de Categorías
                            </h4>
                            
                            <div class="user-info">
                                <div class="user-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <div class="fw-bold"><?= htmlspecialchars($usuario['nombre']) ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($usuario['usuario']) ?></small>
                                </div>
                                <div class="dropdown ms-3">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="perfil.php"><i class="fas fa-user-edit me-2"></i>Mi Perfil</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="auth.php?logout=1"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>
                    
                    <!-- Content -->
                    <div class="p-4">
                        <!-- Mensajes -->
                        <?php if (isset($mensaje)): ?>
                        <div class="alert alert-<?= $tipo_mensaje ?> alert-dismissible fade show" role="alert">
                            <?= htmlspecialchars($mensaje) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-primary mx-auto">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($total_categorias) ?></div>
                                    <div class="stats-label">Total Categorías</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-success mx-auto">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($categorias_activas) ?></div>
                                    <div class="stats-label">Categorías Activas</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-info mx-auto">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($categorias_con_productos) ?></div>
                                    <div class="stats-label">Con Productos</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-warning mx-auto">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($categorias_sin_productos) ?></div>
                                    <div class="stats-label">Sin Productos</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="stats-card">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Acciones Rápidas</h5>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCategoria">
                                            <i class="fas fa-plus me-2"></i>Nueva Categoría
                                        </button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#modalCategoria">
                                                <i class="fas fa-plus me-2"></i>Crear Categoría
                                            </a>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <a href="productos.php" class="btn btn-outline-success w-100">
                                                <i class="fas fa-box me-2"></i>Gestionar Productos
                                            </a>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <a href="analytics.php" class="btn btn-outline-info w-100">
                                                <i class="fas fa-chart-bar me-2"></i>Ver Analytics
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Categories Table -->
                        <div class="row">
                            <div class="col-12">
                                <div class="table-card">
                                    <div class="card-header bg-white border-0 py-3">
                                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Categorías Existentes</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <?php if (empty($categorias)): ?>
                                            <div class="text-center py-5">
                                                <i class="fas fa-tags fa-4x text-muted mb-3"></i>
                                                <h5 class="text-muted">No hay categorías creadas</h5>
                                                <p class="text-muted">Crea tu primera categoría para organizar los productos</p>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCategoria">
                                                    <i class="fas fa-plus me-2"></i>Crear Primera Categoría
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <div class="table-responsive">
                                                <table class="table table-hover mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>ID</th>
                                                            <th>Nombre</th>
                                                            <th>Descripción</th>
                                                            <th>Imagen</th>
                                                            <th>Orden</th>
                                                            <th>Estado</th>
                                                            <th>Productos</th>
                                                            <th>Fecha Creación</th>
                                                            <th>Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($categorias as $categoria): ?>
                                                        <tr>
                                                            <td><strong>#<?= $categoria['id'] ?></strong></td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="stats-icon bg-primary me-3" style="width: 40px; height: 40px; font-size: 16px;">
                                                                        <i class="fas fa-tag"></i>
                                                                    </div>
                                                                    <div>
                                                                        <div class="fw-bold"><?= htmlspecialchars($categoria['nombre']) ?></div>
                                                                        <small class="text-muted">ID: <?= $categoria['id'] ?></small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($categoria['descripcion'])): ?>
                                                                    <span class="text-muted"><?= htmlspecialchars($categoria['descripcion']) ?></span>
                                                                <?php else: ?>
                                                                    <span class="text-muted fst-italic">Sin descripción</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php if (!empty($categoria['imagen'])): ?>
                                                                    <a href="<?= htmlspecialchars($categoria['imagen']) ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                                                        <i class="fas fa-image"></i> Ver
                                                                    </a>
                                                                <?php else: ?>
                                                                    <span class="text-muted fst-italic">Sin imagen</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-secondary"><?= $categoria['orden'] ?></span>
                                                            </td>
                                                            <td>
                                                                <?php if ($categoria['activa'] == 1): ?>
                                                                    <span class="badge-status bg-success text-white">Activa</span>
                                                                <?php else: ?>
                                                                    <span class="badge-status bg-secondary text-white">Inactiva</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="badge bg-info rounded-pill me-2"><?= $categoria['total_productos'] ?></span>
                                                                    <small class="text-muted">productos</small>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <div class="fw-bold"><?= date('d/m/Y', strtotime($categoria['fecha_creacion'])) ?></div>
                                                                    <small class="text-muted"><?= date('H:i', strtotime($categoria['fecha_creacion'])) ?></small>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="btn-group" role="group">
                                                                    <a href="?editar=<?= $categoria['id'] ?>" class="btn btn-outline-primary btn-action btn-sm">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                    
                                                                    <?php if ($categoria['activa'] == 1): ?>
                                                                        <button type="button" class="btn btn-outline-warning btn-action btn-sm" 
                                                                                onclick="cambiarEstado(<?= $categoria['id'] ?>, 0)">
                                                                            <i class="fas fa-pause"></i>
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <button type="button" class="btn btn-outline-success btn-action btn-sm" 
                                                                                onclick="cambiarEstado(<?= $categoria['id'] ?>, 1)">
                                                                            <i class="fas fa-play"></i>
                                                                        </button>
                                                                    <?php endif; ?>
                                                                    
                                                                    <button type="button" class="btn btn-outline-danger btn-action btn-sm" 
                                                                            onclick="confirmarEliminar(<?= $categoria['id'] ?>, '<?= htmlspecialchars($categoria['nombre']) ?>')">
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para crear/editar categoría -->
    <div class="modal fade" id="modalCategoria" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-tag me-2"></i>
                        <?= $categoria_editar ? 'Editar Categoría' : 'Nueva Categoría' ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="accion" value="<?= $categoria_editar ? 'actualizar' : 'crear' ?>">
                        <?php if ($categoria_editar): ?>
                            <input type="hidden" name="id" value="<?= $categoria_editar['id'] ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                <i class="fas fa-tag me-2"></i>Nombre de la Categoría *
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="<?= htmlspecialchars($categoria_editar['nombre'] ?? '') ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">
                                <i class="fas fa-align-left me-2"></i>Descripción
                            </label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlspecialchars($categoria_editar['descripcion'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="imagen" class="form-label">
                                <i class="fas fa-image me-2"></i>URL de Imagen
                            </label>
                            <input type="url" class="form-control" id="imagen" name="imagen" 
                                   value="<?= htmlspecialchars($categoria_editar['imagen'] ?? '') ?>" 
                                   placeholder="https://ejemplo.com/imagen.jpg">
                        </div>
                        
                        <div class="mb-3">
                            <label for="orden" class="form-label">
                                <i class="fas fa-sort-numeric-up me-2"></i>Orden de Visualización
                            </label>
                            <input type="number" class="form-control" id="orden" name="orden" 
                                   value="<?= htmlspecialchars($categoria_editar['orden'] ?? 0) ?>" min="0">
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="activa" name="activa" 
                                       <?= ($categoria_editar['activa'] ?? 1) == 1 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="activa">
                                    <i class="fas fa-toggle-on me-2"></i>Categoría Activa
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            <?= $categoria_editar ? 'Actualizar' : 'Crear' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Formulario oculto para eliminar -->
    <form id="formEliminar" method="POST" style="display: none;">
        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="id" id="idEliminar">
    </form>
    
    <!-- Formulario oculto para cambiar estado -->
    <form id="formCambiarEstado" method="POST" style="display: none;">
        <input type="hidden" name="accion" value="cambiar_estado">
        <input type="hidden" name="id" id="idCambiarEstado">
        <input type="hidden" name="nuevo_estado" id="nuevoEstado">
    </form>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function confirmarEliminar(id, nombre) {
            if (confirm(`¿Estás seguro de que quieres eliminar la categoría "${nombre}"?`)) {
                document.getElementById('idEliminar').value = id;
                document.getElementById('formEliminar').submit();
            }
        }
        
        function cambiarEstado(id, nuevoEstado) {
            const accion = nuevoEstado == 1 ? 'activar' : 'desactivar';
            if (confirm(`¿Estás seguro de que quieres ${accion} esta categoría?`)) {
                document.getElementById('idCambiarEstado').value = id;
                document.getElementById('nuevoEstado').value = nuevoEstado;
                document.getElementById('formCambiarEstado').submit();
            }
        }
        
        // Mostrar modal de edición si hay categoría para editar
        <?php if ($categoria_editar): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('modalCategoria'));
            modal.show();
        });
        <?php endif; ?>
        
        // Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>
