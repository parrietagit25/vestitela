<?php
/**
 * MÓDULO DE GESTIÓN DE USUARIOS
 * 
 * Permite crear, editar, eliminar y gestionar usuarios del sistema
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
            $usuario_nuevo = trim($_POST['usuario'] ?? '');
            $nombre = trim($_POST['nombre'] ?? '');
            $clave = $_POST['clave'] ?? '';
            $stat = $_POST['stat'] ?? 'activo';
            
            if (!empty($usuario_nuevo) && !empty($nombre) && !empty($clave)) {
                try {
                    // Verificar si el usuario ya existe
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = ?");
                    $stmt->execute([$usuario_nuevo]);
                    if ($stmt->fetchColumn() > 0) {
                        $mensaje = "El usuario '{$usuario_nuevo}' ya existe";
                        $tipo_mensaje = "warning";
                    } else {
                        $stmt = $pdo->prepare("INSERT INTO usuarios (usuario, nombre, clave, stat, fecha_log) VALUES (?, ?, ?, ?, NOW())");
                        $stmt->execute([$usuario_nuevo, $nombre, $clave, $stat]);
                        $mensaje = "Usuario creado exitosamente";
                        $tipo_mensaje = "success";
                    }
                } catch (Exception $e) {
                    $mensaje = "Error creando usuario: " . $e->getMessage();
                    $tipo_mensaje = "danger";
                }
            } else {
                $mensaje = "Todos los campos son obligatorios";
                $tipo_mensaje = "warning";
            }
            break;
            
        case 'actualizar':
            $id = $_POST['id'] ?? 0;
            $usuario_nuevo = trim($_POST['usuario'] ?? '');
            $nombre = trim($_POST['nombre'] ?? '');
            $clave = $_POST['clave'] ?? '';
            $stat = $_POST['stat'] ?? 'activo';
            
            if ($id && !empty($usuario_nuevo) && !empty($nombre)) {
                try {
                    // Verificar si el usuario ya existe (excluyendo el actual)
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE usuario = ? AND id != ?");
                    $stmt->execute([$usuario_nuevo, $id]);
                    if ($stmt->fetchColumn() > 0) {
                        $mensaje = "El usuario '{$usuario_nuevo}' ya existe";
                        $tipo_mensaje = "warning";
                    } else {
                        if (!empty($clave)) {
                            // Actualizar con nueva contraseña
                            $stmt = $pdo->prepare("UPDATE usuarios SET usuario = ?, nombre = ?, clave = ?, stat = ? WHERE id = ?");
                            $stmt->execute([$usuario_nuevo, $nombre, $clave, $stat, $id]);
                        } else {
                            // Actualizar sin cambiar contraseña
                            $stmt = $pdo->prepare("UPDATE usuarios SET usuario = ?, nombre = ?, stat = ? WHERE id = ?");
                            $stmt->execute([$usuario_nuevo, $nombre, $stat, $id]);
                        }
                        $mensaje = "Usuario actualizado exitosamente";
                        $tipo_mensaje = "success";
                    }
                } catch (Exception $e) {
                    $mensaje = "Error actualizando usuario: " . $e->getMessage();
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
                    // No permitir eliminar el usuario actual
                    if ($id == $usuario['id']) {
                        $mensaje = "No puedes eliminar tu propio usuario";
                        $tipo_mensaje = "warning";
                    } else {
                        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
                        $stmt->execute([$id]);
                        $mensaje = "Usuario eliminado exitosamente";
                        $tipo_mensaje = "success";
                    }
                } catch (Exception $e) {
                    $mensaje = "Error eliminando usuario: " . $e->getMessage();
                    $tipo_mensaje = "danger";
                }
            }
            break;
            
        case 'cambiar_estado':
            $id = $_POST['id'] ?? 0;
            $nuevo_estado = $_POST['nuevo_estado'] ?? '';
            
            if ($id && $nuevo_estado) {
                try {
                    // No permitir desactivar el usuario actual
                    if ($id == $usuario['id'] && $nuevo_estado === 'inactivo') {
                        $mensaje = "No puedes desactivar tu propio usuario";
                        $tipo_mensaje = "warning";
                    } else {
                        $stmt = $pdo->prepare("UPDATE usuarios SET stat = ? WHERE id = ?");
                        $stmt->execute([$nuevo_estado, $id]);
                        $mensaje = "Estado del usuario actualizado exitosamente";
                        $tipo_mensaje = "success";
                    }
                } catch (Exception $e) {
                    $mensaje = "Error actualizando estado: " . $e->getMessage();
                    $tipo_mensaje = "danger";
                }
            }
            break;
    }
}

// Obtener usuarios
$usuarios = [];
if ($pdo) {
    try {
        // Consulta simplificada sin JOIN con log_seguimiento
        $stmt = $pdo->query("
            SELECT 
                u.*,
                0 as total_sesiones,
                NULL as ultima_visita
            FROM usuarios u
            ORDER BY u.fecha_log DESC
        ");
        $usuarios = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo usuarios: " . $e->getMessage());
    }
}

// Obtener usuario para editar
$usuario_editar = null;
if (isset($_GET['editar']) && $_GET['editar']) {
    $id_editar = $_GET['editar'];
    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->execute([$id_editar]);
        $usuario_editar = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Error obteniendo usuario para editar: " . $e->getMessage());
    }
}

// Estadísticas de usuarios
$stats_usuarios = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("SELECT stat, COUNT(*) as total FROM usuarios GROUP BY stat");
        $stats_usuarios = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo estadísticas de usuarios: " . $e->getMessage());
    }
}

// Calcular estadísticas adicionales
$total_usuarios = count($usuarios);
$usuarios_activos = count(array_filter($usuarios, function($u) { return $u['stat'] === 'activo'; }));
$usuarios_inactivos = count(array_filter($usuarios, function($u) { return $u['stat'] === 'inactivo'; }));
$usuarios_suspendidos = count(array_filter($usuarios, function($u) { return $u['stat'] === 'suspendido'; }));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - Vestitela Admin</title>
    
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
        
        .user-avatar-small {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: white;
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
                        <a class="nav-link" href="categorias.php">
                            <i class="fas fa-tags"></i>Categorías
                        </a>
                        <a class="nav-link active" href="usuarios.php">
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
                                <i class="fas fa-users me-2"></i>Gestión de Usuarios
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
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($total_usuarios) ?></div>
                                    <div class="stats-label">Total Usuarios</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-success mx-auto">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($usuarios_activos) ?></div>
                                    <div class="stats-label">Usuarios Activos</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-warning mx-auto">
                                        <i class="fas fa-pause-circle"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($usuarios_inactivos) ?></div>
                                    <div class="stats-label">Usuarios Inactivos</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-secondary mx-auto">
                                        <i class="fas fa-pause-circle"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($usuarios_suspendidos) ?></div>
                                    <div class="stats-label">Suspendidos</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="stats-card">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Acciones Rápidas</h5>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUsuario">
                                            <i class="fas fa-plus me-2"></i>Nuevo Usuario
                                        </button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <a href="#" class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#modalUsuario">
                                                <i class="fas fa-user-plus me-2"></i>Crear Usuario
                                            </a>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <a href="categorias.php" class="btn btn-outline-success w-100">
                                                <i class="fas fa-tags me-2"></i>Gestionar Categorías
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
                        
                        <!-- Users Table -->
                        <div class="row">
                            <div class="col-12">
                                <div class="table-card">
                                    <div class="card-header bg-white border-0 py-3">
                                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Usuarios del Sistema</h5>
                                    </div>
                                    <div class="card-body p-0">
                                        <?php if (empty($usuarios)): ?>
                                            <div class="text-center py-5">
                                                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                                                <h5 class="text-muted">No hay usuarios registrados</h5>
                                                <p class="text-muted">Crea el primer usuario para comenzar</p>
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUsuario">
                                                    <i class="fas fa-plus me-2"></i>Crear Primer Usuario
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <div class="table-responsive">
                                                <table class="table table-hover mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>ID</th>
                                                            <th>Usuario</th>
                                                            <th>Nombre</th>
                                                            <th>Estado</th>
                                                            <th>Fecha Registro</th>
                                                            <th>Acciones</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($usuarios as $u): ?>
                                                        <tr>
                                                            <td><strong>#<?= $u['id'] ?></strong></td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="user-avatar-small me-3">
                                                                        <i class="fas fa-user"></i>
                                                                    </div>
                                                                    <div>
                                                                        <div class="fw-bold"><?= htmlspecialchars($u['usuario']) ?></div>
                                                                        <?php if ($u['id'] == $usuario['id']): ?>
                                                                            <span class="badge bg-info">Tú</span>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="fw-bold"><?= htmlspecialchars($u['nombre']) ?></div>
                                                                <small class="text-muted">ID: <?= $u['id'] ?></small>
                                                            </td>
                                                            <td>
                                                                <?php if ($u['stat'] === 'activo'): ?>
                                                                    <span class="badge-status bg-success text-white">Activo</span>
                                                                <?php else: ?>
                                                                    <span class="badge-status bg-secondary text-white">Inactivo</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <div class="fw-bold"><?= date('d/m/Y', strtotime($u['fecha_log'])) ?></div>
                                                                    <small class="text-muted"><?= date('H:i', strtotime($u['fecha_log'])) ?></small>
                                                                </div>
                                                            </td>

                                                            <td>
                                                                <div class="btn-group" role="group">
                                                                    <a href="?editar=<?= $u['id'] ?>" class="btn btn-outline-primary btn-action btn-sm">
                                                                        <i class="fas fa-edit"></i>
                                                                    </a>
                                                                    
                                                                    <?php if ($u['id'] != $usuario['id']): ?>
                                                                        <?php if ($u['stat'] === 'activo'): ?>
                                                                            <button type="button" class="btn btn-outline-warning btn-action btn-sm" 
                                                                                    onclick="cambiarEstado(<?= $u['id'] ?>, 'inactivo')">
                                                                                <i class="fas fa-pause"></i>
                                                                            </button>
                                                                        <?php else: ?>
                                                                            <button type="button" class="btn btn-outline-success btn-action btn-sm" 
                                                                                    onclick="cambiarEstado(<?= $u['id'] ?>, 'activo')">
                                                                                <i class="fas fa-play"></i>
                                                                            </button>
                                                                        <?php endif; ?>
                                                                        
                                                                        <button type="button" class="btn btn-outline-danger btn-action btn-sm" 
                                                                                onclick="confirmarEliminar(<?= $u['id'] ?>, '<?= htmlspecialchars($u['usuario']) ?>')">
                                                                            <i class="fas fa-trash"></i>
                                                                        </button>
                                                                    <?php endif; ?>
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

    <!-- Modal para crear/editar usuario -->
    <div class="modal fade" id="modalUsuario" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user me-2"></i>
                        <?= $usuario_editar ? 'Editar Usuario' : 'Nuevo Usuario' ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="accion" value="<?= $usuario_editar ? 'actualizar' : 'crear' ?>">
                        <?php if ($usuario_editar): ?>
                            <input type="hidden" name="id" value="<?= $usuario_editar['id'] ?>">
                        <?php endif; ?>
                        
                        <div class="mb-3">
                            <label for="usuario" class="form-label">
                                <i class="fas fa-user me-2"></i>Nombre de Usuario *
                            </label>
                            <input type="text" class="form-control" id="usuario" name="usuario" 
                                   value="<?= htmlspecialchars($usuario_editar['usuario'] ?? '') ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                <i class="fas fa-id-card me-2"></i>Nombre Completo *
                            </label>
                            <input type="text" class="form-control" id="nombre" name="nombre" 
                                   value="<?= htmlspecialchars($usuario_editar['nombre'] ?? '') ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="clave" class="form-label">
                                <i class="fas fa-lock me-2"></i>
                                <?= $usuario_editar ? 'Nueva Contraseña (dejar en blanco para no cambiar)' : 'Contraseña *' ?>
                            </label>
                            <input type="password" class="form-control" id="clave" name="clave" 
                                   <?= $usuario_editar ? '' : 'required' ?>>
                        </div>
                        
                        <div class="mb-3">
                            <label for="stat" class="form-label">
                                <i class="fas fa-toggle-on me-2"></i>Estado
                            </label>
                            <select class="form-select" id="stat" name="stat">
                                <option value="activo" <?= ($usuario_editar['stat'] ?? '') === 'activo' ? 'selected' : '' ?>>Activo</option>
                                <option value="inactivo" <?= ($usuario_editar['stat'] ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivo</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            <?= $usuario_editar ? 'Actualizar' : 'Crear' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Formularios ocultos -->
    <form id="formEliminar" method="POST" style="display: none;">
        <input type="hidden" name="accion" value="eliminar">
        <input type="hidden" name="id" id="idEliminar">
    </form>
    
    <form id="formCambiarEstado" method="POST" style="display: none;">
        <input type="hidden" name="accion" value="cambiar_estado">
        <input type="hidden" name="id" id="idCambiarEstado">
        <input type="hidden" name="nuevo_estado" id="nuevoEstado">
    </form>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function confirmarEliminar(id, usuario) {
            if (confirm(`¿Estás seguro de que quieres eliminar el usuario "${usuario}"?`)) {
                document.getElementById('idEliminar').value = id;
                document.getElementById('formEliminar').submit();
            }
        }
        
        function cambiarEstado(id, nuevoEstado) {
            const accion = nuevoEstado === 'activo' ? 'activar' : 'desactivar';
            if (confirm(`¿Estás seguro de que quieres ${accion} este usuario?`)) {
                document.getElementById('idCambiarEstado').value = id;
                document.getElementById('nuevoEstado').value = nuevoEstado;
                document.getElementById('formCambiarEstado').submit();
            }
        }
        
        // Mostrar modal de edición si hay usuario para editar
        <?php if ($usuario_editar): ?>
        document.addEventListener('DOMContentLoaded', function() {
            var modal = new bootstrap.Modal(document.getElementById('modalUsuario'));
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
