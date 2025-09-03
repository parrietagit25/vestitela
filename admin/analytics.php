<?php
/**
 * MÓDULO DE ANALYTICS
 * 
 * Muestra estadísticas detalladas de visitantes, páginas y comportamiento
 */

require_once 'auth.php';
requerirAutenticacion();
$usuario = obtenerUsuarioAutenticado();

require_once '../config/database.php';
$pdo = connectDatabase();

// Obtener estadísticas generales
$stats_generales = [];
if ($pdo) {
    try {
        // Total de sesiones únicas
        $stmt = $pdo->query("SELECT COUNT(DISTINCT session_id) as total_sesiones FROM log_seguimiento");
        $stats_generales['total_sesiones'] = $stmt->fetchColumn();
        
        // Total de visitas
        $stmt = $pdo->query("SELECT COUNT(*) as total_visitas FROM log_seguimiento");
        $stats_generales['total_visitas'] = $stmt->fetchColumn();
        
        // Total de IPs únicas
        $stmt = $pdo->query("SELECT COUNT(DISTINCT ip_address) as total_ips FROM log_seguimiento");
        $stats_generales['total_ips'] = $stmt->fetchColumn();
        
        // Total de navegadores únicos
        $stmt = $pdo->query("SELECT COUNT(DISTINCT browser) as total_navegadores FROM log_seguimiento");
        $stats_generales['total_navegadores'] = $stmt->fetchColumn();
    } catch (Exception $e) {
        error_log("Error obteniendo estadísticas generales: " . $e->getMessage());
    }
}

// Obtener visitantes por día (últimos 30 días)
$visitantes_por_dia = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT 
                DATE(fecha_visita) as fecha,
                COUNT(DISTINCT session_id) as sesiones,
                COUNT(*) as visitas
            FROM log_seguimiento 
            WHERE fecha_visita >= DATE_SUB(NOW(), INTERVAL 30 DAY)
            GROUP BY DATE(fecha_visita)
            ORDER BY fecha DESC
            LIMIT 30
        ");
        $visitantes_por_dia = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo visitantes por día: " . $e->getMessage());
    }
}

// Obtener páginas más visitadas
$paginas_populares = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT 
                pagina,
                COUNT(*) as visitas,
                COUNT(DISTINCT session_id) as sesiones_unicas
            FROM log_seguimiento 
            GROUP BY pagina 
            ORDER BY visitas DESC 
            LIMIT 10
        ");
        $paginas_populares = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo páginas populares: " . $e->getMessage());
    }
}

// Obtener dispositivos y navegadores
$dispositivos_navegadores = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT 
                dispositivo,
                browser,
                COUNT(*) as visitas
            FROM log_seguimiento 
            GROUP BY dispositivo, browser 
            ORDER BY visitas DESC 
            LIMIT 15
        ");
        $dispositivos_navegadores = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo dispositivos y navegadores: " . $e->getMessage());
    }
}

// Obtener actividad por hora
$actividad_por_hora = [];
if ($pdo) {
    try {
        $stmt = $pdo->query("
            SELECT 
                HOUR(fecha_visita) as hora,
                COUNT(*) as visitas
            FROM log_seguimiento 
            WHERE fecha_visita >= DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY HOUR(fecha_visita)
            ORDER BY hora
        ");
        $actividad_por_hora = $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo actividad por hora: " . $e->getMessage());
    }
}

// Función para formatear números
function formatearNumero($numero) {
    if ($numero >= 1000000) {
        return round($numero / 1000000, 1) . 'M';
    } elseif ($numero >= 1000) {
        return round($numero / 1000, 1) . 'K';
    }
    return $numero;
}

// Función para obtener color del dispositivo
function getDeviceColor($dispositivo) {
    $colores = [
        'Desktop' => '#4e73df',
        'Mobile' => '#1cc88a',
        'Tablet' => '#f6c23e',
        'Unknown' => '#858796'
    ];
    return $colores[$dispositivo] ?? '#858796';
}

// Función para obtener color del navegador
function getBrowserColor($browser) {
    $colores = [
        'Chrome' => '#4285f4',
        'Firefox' => '#ff7139',
        'Safari' => '#06c',
        'Edge' => '#0078d4',
        'Opera' => '#ff1b2d',
        'Unknown' => '#858796'
    ];
    return $colores[$browser] ?? '#858796';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics - Vestitela Admin</title>
    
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
        
        .chart-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            border: none;
            margin-bottom: 30px;
        }
        
        .chart-header {
            background: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 20px 25px;
            border-radius: 15px 15px 0 0;
        }
        
        .chart-body {
            padding: 25px;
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
        
        .device-badge {
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: white;
        }
        
        .browser-badge {
            padding: 6px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 500;
            color: white;
        }
        
        .metric-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 0;
            border-bottom: 1px solid #f1f3f4;
        }
        
        .metric-item:last-child {
            border-bottom: none;
        }
        
        .metric-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .metric-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            color: white;
        }
        
        .metric-details h6 {
            margin: 0;
            font-weight: 600;
            color: #495057;
        }
        
        .metric-details small {
            color: #6c757d;
        }
        
        .metric-value {
            font-weight: 700;
            font-size: 18px;
            color: #495057;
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
                        <a class="nav-link" href="usuarios.php">
                            <i class="fas fa-users"></i>Usuarios
                        </a>
                        <a class="nav-link active" href="analytics.php">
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
                                <i class="fas fa-chart-line me-2"></i>Analytics y Estadísticas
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
                        <!-- Statistics Cards -->
                        <div class="row mb-4">
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-primary mx-auto">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="stats-number"><?= formatearNumero($stats_generales['total_sesiones'] ?? 0) ?></div>
                                    <div class="stats-label">Sesiones Únicas</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-success mx-auto">
                                        <i class="fas fa-eye"></i>
                                    </div>
                                    <div class="stats-number"><?= formatearNumero($stats_generales['total_visitas'] ?? 0) ?></div>
                                    <div class="stats-label">Total Visitas</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-info mx-auto">
                                        <i class="fas fa-globe"></i>
                                    </div>
                                    <div class="stats-number"><?= formatearNumero($stats_generales['total_ips'] ?? 0) ?></div>
                                    <div class="stats-label">IPs Únicas</div>
                                </div>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <div class="stats-card text-center">
                                    <div class="stats-icon bg-warning mx-auto">
                                        <i class="fas fa-browser"></i>
                                    </div>
                                    <div class="stats-number"><?= formatearNumero($stats_generales['total_navegadores'] ?? 0) ?></div>
                                    <div class="stats-label">Navegadores</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Charts Row -->
                        <div class="row mb-4">
                            <!-- Visitantes por día -->
                            <div class="col-lg-8 mb-4">
                                <div class="chart-card">
                                    <div class="chart-header">
                                        <h5 class="mb-0"><i class="fas fa-chart-area me-2"></i>Visitantes por Día (Últimos 30 días)</h5>
                                    </div>
                                    <div class="chart-body">
                                        <canvas id="chartVisitantes" height="100"></canvas>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Actividad por hora -->
                            <div class="col-lg-4 mb-4">
                                <div class="chart-card">
                                    <div class="chart-header">
                                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Actividad por Hora</h5>
                                    </div>
                                    <div class="chart-body">
                                        <canvas id="chartHoras" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Páginas más visitadas -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="chart-card">
                                    <div class="chart-header">
                                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Páginas Más Visitadas</h5>
                                    </div>
                                    <div class="chart-body">
                                        <?php if (empty($paginas_populares)): ?>
                                            <div class="text-center py-4">
                                                <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                                                <h6 class="text-muted">No hay datos de páginas visitadas</h6>
                                                <p class="text-muted">Las estadísticas aparecerán cuando haya visitas</p>
                                            </div>
                                        <?php else: ?>
                                            <div class="table-responsive">
                                                <table class="table table-hover mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Página</th>
                                                            <th>Total Visitas</th>
                                                            <th>Sesiones Únicas</th>
                                                            <th>Promedio por Sesión</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($paginas_populares as $pagina): ?>
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="metric-icon bg-primary me-3">
                                                                        <i class="fas fa-file-alt"></i>
                                                                    </div>
                                                                    <div>
                                                                        <div class="fw-bold"><?= htmlspecialchars($pagina['pagina']) ?></div>
                                                                        <small class="text-muted">URL de la página</small>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-primary rounded-pill fs-6"><?= number_format($pagina['visitas']) ?></span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-info rounded-pill fs-6"><?= number_format($pagina['sesiones_unicas']) ?></span>
                                                            </td>
                                                            <td>
                                                                <?php 
                                                                $promedio = $pagina['sesiones_unicas'] > 0 ? round($pagina['visitas'] / $pagina['sesiones_unicas'], 1) : 0;
                                                                ?>
                                                                <span class="badge bg-success rounded-pill fs-6"><?= $promedio ?></span>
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
                        
                        <!-- Dispositivos y navegadores -->
                        <div class="row">
                            <div class="col-12">
                                <div class="chart-card">
                                    <div class="chart-header">
                                        <h5 class="mb-0"><i class="fas fa-mobile-alt me-2"></i>Dispositivos y Navegadores</h5>
                                    </div>
                                    <div class="chart-body">
                                        <?php if (empty($dispositivos_navegadores)): ?>
                                            <div class="text-center py-4">
                                                <i class="fas fa-mobile-alt fa-3x text-muted mb-3"></i>
                                                <h6 class="text-muted">No hay datos de dispositivos</h6>
                                                <p class="text-muted">Las estadísticas aparecerán cuando haya visitas</p>
                                            </div>
                                        <?php else: ?>
                                            <div class="row">
                                                <?php foreach ($dispositivos_navegadores as $item): ?>
                                                <div class="col-md-6 col-lg-4 mb-3">
                                                    <div class="metric-item">
                                                        <div class="metric-info">
                                                            <div class="metric-icon" style="background-color: <?= getDeviceColor($item['dispositivo']) ?>">
                                                                <i class="fas fa-<?= $item['dispositivo'] === 'Mobile' ? 'mobile-alt' : ($item['dispositivo'] === 'Tablet' ? 'tablet-alt' : 'desktop') ?>"></i>
                                                            </div>
                                                            <div class="metric-details">
                                                                <h6><?= htmlspecialchars($item['dispositivo']) ?></h6>
                                                                <small><?= htmlspecialchars($item['browser']) ?></small>
                                                            </div>
                                                        </div>
                                                        <div class="metric-value">
                                                            <?= number_format($item['visitas']) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endforeach; ?>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Chart.js - Visitantes por día
        const ctxVisitantes = document.getElementById('chartVisitantes').getContext('2d');
        const chartVisitantes = new Chart(ctxVisitantes, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_reverse(array_column($visitantes_por_dia, 'fecha'))) ?>,
                datasets: [{
                    label: 'Sesiones Únicas',
                    data: <?= json_encode(array_reverse(array_column($visitantes_por_dia, 'sesiones'))) ?>,
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Total Visitas',
                    data: <?= json_encode(array_reverse(array_column($visitantes_por_dia, 'visitas'))) ?>,
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    }
                }
            }
        });
        
        // Chart.js - Actividad por hora
        const ctxHoras = document.getElementById('chartHoras').getContext('2d');
        const chartHoras = new Chart(ctxHoras, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($actividad_por_hora, 'hora')) ?>,
                datasets: [{
                    label: 'Visitas',
                    data: <?= json_encode(array_column($actividad_por_hora, 'visitas')) ?>,
                    backgroundColor: 'rgba(78, 115, 223, 0.8)',
                    borderColor: '#4e73df',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    }
                }
            }
        });
        
        // Tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>
