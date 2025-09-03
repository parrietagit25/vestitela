<?php
/**
 * PANEL DE CONFIGURACIÓN DEL SISTEMA - VESTITELA
 * 
 * Permite administrar todas las configuraciones globales del sistema
 */

session_start();
require_once '../config/database.php';
require_once '../includes/ConfiguracionSistema.php';

// Verificar autenticación
if (!isset($_SESSION['admin_usuario_id']) || empty($_SESSION['admin_usuario_id'])) {
    header('Location: login.php');
    exit;
}

$configSistema = ConfiguracionSistema::getInstance();
$mensaje = '';
$error = '';

// Procesar formulario de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'actualizar_contacto':
                $configuraciones = [
                    'telefono_principal' => $_POST['telefono_principal'] ?? '',
                    'whatsapp_numero' => $_POST['whatsapp_numero'] ?? '',
                    'email_principal' => $_POST['email_principal'] ?? '',
                    'direccion_principal' => $_POST['direccion_principal'] ?? '',
                    'horario_atencion' => $_POST['horario_atencion'] ?? ''
                ];
                
                if ($configSistema->actualizarMultiples($configuraciones)) {
                    $mensaje = '✅ Configuraciones de contacto actualizadas correctamente';
                } else {
                    $error = '❌ Error al actualizar las configuraciones';
                }
                break;
                
            case 'actualizar_empresa':
                $configuraciones = [
                    'nombre_empresa' => $_POST['nombre_empresa'] ?? '',
                    'slogan_empresa' => $_POST['slogan_empresa'] ?? '',
                    'moneda' => $_POST['moneda'] ?? 'USD'
                ];
                
                if ($configSistema->actualizarMultiples($configuraciones)) {
                    $mensaje = '✅ Configuraciones de empresa actualizadas correctamente';
                } else {
                    $error = '❌ Error al actualizar las configuraciones';
                }
                break;
                
            case 'actualizar_redes_sociales':
                $configuraciones = [
                    'redes_sociales_facebook' => $_POST['facebook'] ?? '',
                    'redes_sociales_instagram' => $_POST['instagram'] ?? '',
                    'redes_sociales_twitter' => $_POST['twitter'] ?? ''
                ];
                
                if ($configSistema->actualizarMultiples($configuraciones)) {
                    $mensaje = '✅ Redes sociales actualizadas correctamente';
                } else {
                    $error = '❌ Error al actualizar las redes sociales';
                }
                break;
                
            case 'actualizar_sistema':
                $configuraciones = [
                    'impuesto_porcentaje' => $_POST['impuesto_porcentaje'] ?? '7',
                    'envio_gratis_minimo' => $_POST['envio_gratis_minimo'] ?? '50',
                    'politica_devolucion_dias' => $_POST['politica_devolucion_dias'] ?? '30'
                ];
                
                if ($configSistema->actualizarMultiples($configuraciones)) {
                    $mensaje = '✅ Configuraciones del sistema actualizadas correctamente';
                } else {
                    $error = '❌ Error al actualizar las configuraciones del sistema';
                }
                break;
        }
        
        // Recargar configuraciones
        $configSistema->recargar();
    }
}

// Obtener configuraciones por categoría
$configContacto = $configSistema->obtenerPorCategoria('contacto');
$configEmpresa = $configSistema->obtenerPorCategoria('general');
$configRedes = $configSistema->obtenerPorCategoria('redes_sociales');
$configSistemaConfig = array_merge(
    $configSistema->obtenerPorCategoria('general'),
    $configSistema->obtenerPorCategoria('sistema')
);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración del Sistema - Vestitela Admin</title>
    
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
        
        .config-section {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease;
            border: none;
            margin-bottom: 20px;
        }
        
        .config-section:hover {
            transform: translateY(-2px);
        }
        
        .config-section h5 {
            color: #2c3e50;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .config-value {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 8px;
            font-family: monospace;
            border: 1px solid #e9ecef;
        }
        
        .config-description {
            color: #6c757d;
            font-size: 0.9em;
            margin-top: 5px;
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
            background: rgba(102, 126, 234, 0.2);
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
                        <a class="nav-link" href="analytics.php">
                            <i class="fas fa-chart-line"></i>Analytics
                        </a>
                        <a class="nav-link active" href="configuracion.php">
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
                            <h4 class="mb-0">Configuración del Sistema</h4>
                            
                            <div class="user-info">
                                <div class="user-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Administrador</div>
                                    <small class="text-muted">Sistema</small>
                                </div>
                                <div class="dropdown ms-3">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-cog"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="index.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </nav>
                    
                    <!-- Configuration Content -->
                    <div class="p-4">

                <!-- Mensajes -->
                <?php if ($mensaje): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($mensaje) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($error) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Configuración de Contacto -->
                <div class="config-section">
                    <h5><i class="fas fa-phone text-primary"></i> Información de Contacto</h5>
                    <p class="text-muted">Configura la información de contacto que aparecerá en todo el sitio</p>
                    
                    <form method="POST" class="row g-3">
                        <input type="hidden" name="accion" value="actualizar_contacto">
                        
                        <div class="col-md-6">
                            <label for="telefono_principal" class="form-label">
                                <strong>📞 Teléfono Principal *</strong>
                            </label>
                            <input type="tel" class="form-control" id="telefono_principal" name="telefono_principal" 
                                   value="<?= htmlspecialchars($configSistema->obtenerTelefonoPrincipal()) ?>" required>
                            <div class="config-description">
                                Este número aparecerá en el header, footer y botón de WhatsApp
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="whatsapp_numero" class="form-label">
                                <strong>📱 Número de WhatsApp *</strong>
                            </label>
                            <input type="tel" class="form-control" id="whatsapp_numero" name="whatsapp_numero" 
                                   value="<?= htmlspecialchars($configSistema->obtenerWhatsApp()) ?>" required>
                            <div class="config-description">
                                Solo números, sin + ni espacios (ej: 50736805249)
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label for="email_principal" class="form-label">
                                <strong>✉️ Email Principal</strong>
                            </label>
                            <input type="email" class="form-control" id="email_principal" name="email_principal" 
                                   value="<?= htmlspecialchars($configSistema->obtenerEmailPrincipal()) ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="direccion_principal" class="form-label">
                                <strong>📍 Dirección Principal</strong>
                            </label>
                            <input type="text" class="form-control" id="direccion_principal" name="direccion_principal" 
                                   value="<?= htmlspecialchars($configSistema->obtenerDireccionPrincipal()) ?>">
                        </div>
                        
                        <div class="col-12">
                            <label for="horario_atencion" class="form-label">
                                <strong>🕒 Horario de Atención</strong>
                            </label>
                            <input type="text" class="form-control" id="horario_atencion" name="horario_atencion" 
                                   value="<?= htmlspecialchars($configSistema->obtenerHorarioAtencion()) ?>">
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Actualizar Contacto
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Configuración de Empresa -->
                <div class="config-section">
                    <h5><i class="fas fa-building text-primary"></i> Información de la Empresa</h5>
                    <p class="text-muted">Configura la información básica de tu empresa</p>
                    
                    <form method="POST" class="row g-3">
                        <input type="hidden" name="accion" value="actualizar_empresa">
                        
                        <div class="col-md-6">
                            <label for="nombre_empresa" class="form-label">
                                <strong>🏢 Nombre de la Empresa</strong>
                            </label>
                            <input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa" 
                                   value="<?= htmlspecialchars($configSistema->obtenerNombreEmpresa()) ?>">
                        </div>
                        
                        <div class="col-md-6">
                            <label for="moneda" class="form-label">
                                <strong>💰 Moneda Principal</strong>
                            </label>
                            <select class="form-select" id="moneda" name="moneda">
                                <option value="USD" <?= $configSistema->obtener('moneda') === 'USD' ? 'selected' : '' ?>>USD - Dólar Estadounidense</option>
                                <option value="EUR" <?= $configSistema->obtener('moneda') === 'EUR' ? 'selected' : '' ?>>EUR - Euro</option>
                                <option value="PAB" <?= $configSistema->obtener('moneda') === 'PAB' ? 'selected' : '' ?>>PAB - Balboa Panameño</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label for="slogan_empresa" class="form-label">
                                <strong>💬 Slogan de la Empresa</strong>
                            </label>
                            <input type="text" class="form-control" id="slogan_empresa" name="slogan_empresa" 
                                   value="<?= htmlspecialchars($configSistema->obtenerSloganEmpresa()) ?>">
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Actualizar Empresa
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Redes Sociales -->
                <div class="config-section">
                    <h5><i class="fas fa-share-alt text-primary"></i> Redes Sociales</h5>
                    <p class="text-muted">Configura los enlaces a tus redes sociales</p>
                    
                    <form method="POST" class="row g-3">
                        <input type="hidden" name="accion" value="actualizar_redes_sociales">
                        
                        <div class="col-md-4">
                            <label for="facebook" class="form-label">
                                <strong>📘 Facebook</strong>
                            </label>
                            <input type="url" class="form-control" id="facebook" name="facebook" 
                                   value="<?= htmlspecialchars($configSistema->obtener('redes_sociales_facebook')) ?>" 
                                   placeholder="https://facebook.com/tuempresa">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="instagram" class="form-label">
                                <strong>📷 Instagram</strong>
                            </label>
                            <input type="url" class="form-control" id="instagram" name="instagram" 
                                   value="<?= htmlspecialchars($configSistema->obtener('redes_sociales_instagram')) ?>" 
                                   placeholder="https://instagram.com/tuempresa">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="twitter" class="form-label">
                                <strong>🐦 Twitter</strong>
                            </label>
                            <input type="url" class="form-control" id="twitter" name="twitter" 
                                   value="<?= htmlspecialchars($configSistema->obtener('redes_sociales_twitter')) ?>" 
                                   placeholder="https://twitter.com/tuempresa">
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Actualizar Redes Sociales
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Configuración del Sistema -->
                <div class="config-section">
                    <h5><i class="fas fa-cogs text-primary"></i> Configuración del Sistema</h5>
                    <p class="text-muted">Configuraciones técnicas y de negocio</p>
                    
                    <form method="POST" class="row g-3">
                        <input type="hidden" name="accion" value="actualizar_sistema">
                        
                        <div class="col-md-4">
                            <label for="impuesto_porcentaje" class="form-label">
                                <strong>💸 Porcentaje de Impuesto (%)</strong>
                            </label>
                            <input type="number" class="form-control" id="impuesto_porcentaje" name="impuesto_porcentaje" 
                                   value="<?= htmlspecialchars($configSistema->obtener('impuesto_porcentaje', '7')) ?>" 
                                   min="0" max="100" step="0.01">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="envio_gratis_minimo" class="form-label">
                                <strong>🚚 Envío Gratis (Mínimo)</strong>
                            </label>
                            <input type="number" class="form-control" id="envio_gratis_minimo" name="envio_gratis_minimo" 
                                   value="<?= htmlspecialchars($configSistema->obtener('envio_gratis_minimo', '50')) ?>" 
                                   min="0" step="0.01">
                        </div>
                        
                        <div class="col-md-4">
                            <label for="politica_devolucion_dias" class="form-label">
                                <strong>🔄 Días para Devolución</strong>
                            </label>
                            <input type="number" class="form-control" id="politica_devolucion_dias" name="politica_devolucion_dias" 
                                   value="<?= htmlspecialchars($configSistema->obtener('politica_devolucion_dias', '30')) ?>" 
                                   min="1" max="365">
                        </div>
                        
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Actualizar Sistema
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Vista Previa de Cambios -->
                <div class="config-section">
                    <h5><i class="fas fa-eye text-primary"></i> Vista Previa de Cambios</h5>
                    <p class="text-muted">Cómo se verán los cambios en el sitio</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>📱 Header del Sitio</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Teléfono:</strong> <span class="config-value"><?= htmlspecialchars($configSistema->obtenerTelefonoPrincipal()) ?></span></p>
                                    <p><strong>Dirección:</strong> <span class="config-value"><?= htmlspecialchars($configSistema->obtenerDireccionPrincipal()) ?></span></p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h6>💬 Botón de WhatsApp</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Número:</strong> <span class="config-value"><?= htmlspecialchars($configSistema->obtenerWhatsApp()) ?></span></p>
                                    <p><strong>Enlace:</strong> <span class="config-value">wa.me/<?= htmlspecialchars($configSistema->obtenerWhatsApp()) ?></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enlaces de Navegación -->
                <div class="row mt-4 mb-4">
                    <div class="col-12 text-center">
                        <a href="index.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="productos.php" class="btn btn-outline-primary me-2">
                            <i class="fas fa-box"></i> Productos
                        </a>
                        <a href="../index.php" class="btn btn-outline-success" target="_blank">
                            <i class="fas fa-eye"></i> Ver Sitio
                        </a>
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
        // Validación de formularios
        document.addEventListener('DOMContentLoaded', function() {
            // Validar número de WhatsApp (solo números)
            document.getElementById('whatsapp_numero').addEventListener('input', function(e) {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
            
            // Validar teléfono principal
            document.getElementById('telefono_principal').addEventListener('input', function(e) {
                // Permitir números, espacios, +, -, (, )
                this.value = this.value.replace(/[^0-9\s\+\-\(\)]/g, '');
            });
            
            // Mostrar confirmación antes de enviar
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    if (!confirm('¿Estás seguro de que quieres actualizar estas configuraciones?')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>
