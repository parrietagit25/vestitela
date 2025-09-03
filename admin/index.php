<?php
/**
 * DASHBOARD PRINCIPAL DE ADMINISTRACIÓN
 * 
 * Panel principal con estadísticas y acceso a todas las funciones
 */

// Incluir sistema de autenticación
require_once 'auth.php';

// Requerir autenticación
requerirAutenticacion();

// Obtener datos del usuario autenticado
$usuario = obtenerUsuarioAutenticado();

// Obtener estadísticas de la base de datos
$stats = getDatabaseStats();

// Incluir tracking de visitantes
require_once '../includes/visitor_tracker.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Vestitela Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-tachometer-alt"></i>Dashboard
                        </a>
                        <a class="nav-link" href="productos.php">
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
                            <h4 class="mb-0">Dashboard</h4>
                            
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
                                        <li><a class="dropdown-item" href="?logout=1"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>
                    
                    <!-- Dashboard Content -->
                    <div class="p-4">
                        <!-- Welcome Message -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="stats-card">
                                    <div class="d-flex align-items-center">
                                        <div class="stats-icon bg-primary me-3">
                                            <i class="fas fa-hand-wave"></i>
                                        </div>
                                        <div>
                                            <h4 class="mb-1">¡Bienvenido, <?= htmlspecialchars($usuario['nombre']) ?>!</h4>
                                            <p class="mb-0 text-muted">Panel de administración de Vestitela - Gestiona productos, usuarios y analiza el tráfico</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-primary mx-auto">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($stats['total_usuarios'] ?? 0) ?></div>
                                    <div class="stats-label">Usuarios Totales</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-success mx-auto">
                                        <i class="fas fa-box"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($stats['total_productos'] ?? 0) ?></div>
                                    <div class="stats-label">Productos</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-info mx-auto">
                                        <i class="fas fa-tags"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($stats['total_categorias'] ?? 0) ?></div>
                                    <div class="stats-label">Categorías</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-warning mx-auto">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div class="stats-number"><?= number_format($stats['visitantes_hoy'] ?? 0) ?></div>
                                    <div class="stats-label">Visitantes Hoy</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="stats-card">
                                    <h5 class="mb-3"><i class="fas fa-bolt me-2"></i>Acciones Rápidas</h5>
                                    <div class="row">
                                        <div class="col-md-3 mb-3">
                                            <a href="productos.php?action=nuevo" class="btn btn-primary w-100">
                                                <i class="fas fa-plus me-2"></i>Nuevo Producto
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <a href="categorias.php?action=nueva" class="btn btn-success w-100">
                                                <i class="fas fa-tag me-2"></i>Nueva Categoría
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <a href="usuarios.php?action=nuevo" class="btn btn-info w-100">
                                                <i class="fas fa-user-plus me-2"></i>Nuevo Usuario
                                            </a>
                                        </div>
                                        <div class="col-md-3 mb-3">
                                            <a href="analytics.php" class="btn btn-warning w-100">
                                                <i class="fas fa-chart-bar me-2"></i>Ver Analytics
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Recent Activity & Analytics Preview -->
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="stats-card">
                                    <h5 class="mb-3"><i class="fas fa-clock me-2"></i>Actividad Reciente</h5>
                                    <div class="list-group list-group-flush">
                                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                            <div>
                                                <i class="fas fa-eye text-primary me-2"></i>
                                                <span>Páginas vistas hoy</span>
                                            </div>
                                            <span class="badge bg-primary rounded-pill"><?= number_format($stats['paginas_hoy'] ?? 0) ?></span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                            <div>
                                                <i class="fas fa-users text-success me-2"></i>
                                                <span>Usuarios activos</span>
                                            </div>
                                            <span class="badge bg-success rounded-pill"><?= number_format($stats['total_usuarios'] ?? 0) ?></span>
                                        </div>
                                        <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                            <div>
                                                <i class="fas fa-box text-info me-2"></i>
                                                <span>Productos disponibles</span>
                                            </div>
                                            <span class="badge bg-info rounded-pill"><?= number_format($stats['total_productos'] ?? 0) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-4">
                                <div class="stats-card">
                                    <h5 class="mb-3"><i class="fas fa-chart-pie me-2"></i>Resumen del Sistema</h5>
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <div class="p-3">
                                                <div class="h4 text-primary mb-1"><?= number_format($stats['total_categorias'] ?? 0) ?></div>
                                                <small class="text-muted">Categorías</small>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="p-3">
                                                <div class="h4 text-success mb-1"><?= number_format($stats['visitantes_hoy'] ?? 0) ?></div>
                                                <small class="text-muted">Visitantes Hoy</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-center mt-3">
                                        <a href="analytics.php" class="btn btn-outline-primary btn-sm">
                                            Ver Reporte Completo
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-refresh de estadísticas cada 5 minutos
        setInterval(function() {
            location.reload();
        }, 300000);
        
        // Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>
