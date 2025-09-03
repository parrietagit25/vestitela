<?php
/**
 * SCRIPT DE INSTALACIÓN AUTOMÁTICA - TABLA DE CONFIGURACIÓN
 * 
 * Este archivo crea automáticamente la tabla de configuración
 * y las configuraciones iniciales del sistema
 */

session_start();
require_once '../config/database.php';

$mensaje = '';
$error = '';
$tablaCreada = false;

// Verificar si la tabla ya existe
try {
    $stmt = $pdo->query("SHOW TABLES LIKE 'configuracion_sistema'");
    $tablaExiste = $stmt->rowCount() > 0;
} catch (Exception $e) {
    $tablaExiste = false;
}

// Procesar instalación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['instalar'])) {
    try {
        // Crear tabla
        $sqlTabla = "
        CREATE TABLE IF NOT EXISTS `configuracion_sistema` (
          `id` int(11) NOT NULL AUTO_INCREMENT,
          `clave` varchar(100) NOT NULL,
          `valor` text NOT NULL,
          `descripcion` varchar(255) DEFAULT NULL,
          `tipo` enum('texto','numero','email','telefono','url','boolean') DEFAULT 'texto',
          `categoria` varchar(50) DEFAULT 'general',
          `fecha_creacion` timestamp DEFAULT CURRENT_TIMESTAMP,
          `fecha_actualizacion` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          PRIMARY KEY (`id`),
          UNIQUE KEY `clave` (`clave`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
        ";
        
        $pdo->exec($sqlTabla);
        
        // Crear índices
        $pdo->exec("CREATE INDEX `idx_categoria` ON `configuracion_sistema` (`categoria`)");
        $pdo->exec("CREATE INDEX `idx_tipo` ON `configuracion_sistema` (`tipo`)");
        
        // Insertar configuraciones iniciales
        $configuraciones = [
            ['telefono_principal', '+507 3680-5249', 'Número de teléfono principal del negocio', 'telefono', 'contacto'],
            ['whatsapp_numero', '50736805249', 'Número de WhatsApp (sin + ni espacios)', 'telefono', 'contacto'],
            ['email_principal', 'info@vestitela.com', 'Email principal de contacto', 'email', 'contacto'],
            ['direccion_principal', 'Panamá, Panamá', 'Dirección principal del negocio', 'texto', 'contacto'],
            ['nombre_empresa', 'Vestitela', 'Nombre de la empresa', 'texto', 'general'],
            ['slogan_empresa', 'Tu estilo, nuestra pasión', 'Slogan o lema de la empresa', 'texto', 'general'],
            ['horario_atencion', 'Lunes a Viernes: 9:00 AM - 6:00 PM', 'Horario de atención al cliente', 'texto', 'contacto'],
            ['redes_sociales_facebook', 'https://facebook.com/vestitela', 'URL de Facebook', 'url', 'redes_sociales'],
            ['redes_sociales_instagram', 'https://instagram.com/vestitela', 'URL de Instagram', 'url', 'redes_sociales'],
            ['redes_sociales_twitter', 'https://twitter.com/vestitela', 'URL de Twitter', 'url', 'redes_sociales'],
            ['moneda', 'USD', 'Moneda principal del sitio', 'texto', 'general'],
            ['impuesto_porcentaje', '7', 'Porcentaje de impuesto aplicable', 'numero', 'general'],
            ['envio_gratis_minimo', '50', 'Monto mínimo para envío gratis', 'numero', 'general'],
            ['politica_devolucion_dias', '30', 'Días permitidos para devoluciones', 'numero', 'general'],
            ['mantenimiento_modo', '0', 'Modo mantenimiento (0=no, 1=si)', 'boolean', 'sistema'],
            ['mensaje_mantenimiento', 'Sitio en mantenimiento. Volveremos pronto.', 'Mensaje de mantenimiento', 'texto', 'sistema']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO configuracion_sistema (clave, valor, descripcion, tipo, categoria) VALUES (?, ?, ?, ?, ?)");
        
        foreach ($configuraciones as $config) {
            $stmt->execute($config);
        }
        
        $mensaje = '✅ Tabla de configuración creada exitosamente con todas las configuraciones iniciales';
        $tablaCreada = true;
        
    } catch (Exception $e) {
        $error = '❌ Error al crear la tabla: ' . $e->getMessage();
    }
}

// Verificar estado actual
try {
    if ($tablaExiste) {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM configuracion_sistema");
        $totalConfigs = $stmt->fetch()['total'];
    }
} catch (Exception $e) {
    $totalConfigs = 0;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalar Sistema de Configuración - Vestitela</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .install-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: none;
        }
        .status-success {
            border-left: 5px solid #28a745;
        }
        .status-warning {
            border-left: 5px solid #ffc107;
        }
        .status-danger {
            border-left: 5px solid #dc3545;
        }
        .btn-install {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 18px;
        }
        .btn-install:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="install-card">
                    <div class="text-center mb-4">
                        <i class="fas fa-cog fa-3x text-primary mb-3"></i>
                        <h2 class="text-primary">⚙️ Instalador del Sistema de Configuración</h2>
                        <p class="text-muted">Vestitela - Panel de Administración</p>
                    </div>
                    
                    <!-- Estado Actual -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card <?= $tablaExiste ? 'status-success' : 'status-warning' ?>">
                                <div class="card-body text-center">
                                    <i class="fas <?= $tablaExiste ? 'fa-check-circle text-success' : 'fa-exclamation-triangle text-warning' ?> fa-2x mb-2"></i>
                                    <h5>Estado de la Tabla</h5>
                                    <p class="mb-0">
                                        <?= $tablaExiste ? '✅ Tabla Existe' : '⚠️ Tabla No Existe' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card <?= $tablaExiste && $totalConfigs > 0 ? 'status-success' : 'status-warning' ?>">
                                <div class="card-body text-center">
                                    <i class="fas <?= $tablaExiste && $totalConfigs > 0 ? 'fa-database text-success' : 'fa-database text-warning' ?> fa-2x mb-2"></i>
                                    <h5>Configuraciones</h5>
                                    <p class="mb-0">
                                        <?= $tablaExiste ? $totalConfigs . ' configuraciones' : 'No hay datos' ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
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
                    
                    <!-- Acciones -->
                    <?php if (!$tablaExiste || $totalConfigs == 0): ?>
                        <div class="text-center mb-4">
                            <h5 class="text-warning mb-3">
                                <i class="fas fa-exclamation-triangle"></i> 
                                Instalación Requerida
                            </h5>
                            <p class="text-muted">
                                El sistema de configuración necesita ser instalado. 
                                Esto creará la tabla necesaria y las configuraciones iniciales.
                            </p>
                        </div>
                        
                        <form method="POST" class="text-center">
                            <button type="submit" name="instalar" class="btn btn-install text-white" 
                                    onclick="return confirm('¿Estás seguro de que quieres instalar el sistema de configuración?')">
                                <i class="fas fa-download me-2"></i>
                                Instalar Sistema de Configuración
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="text-center">
                            <div class="alert alert-success">
                                <h5><i class="fas fa-check-circle"></i> Sistema Instalado Correctamente</h5>
                                <p class="mb-0">El sistema de configuración ya está funcionando. Puedes proceder a usarlo.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Información del Sistema -->
                    <div class="mt-4">
                        <h5><i class="fas fa-info-circle text-info"></i> Información del Sistema</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><strong>Base de Datos:</strong> <?= $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) ?></li>
                                    <li><strong>Servidor:</strong> <?= $pdo->getAttribute(PDO::ATTR_SERVER_VERSION) ?></li>
                                    <li><strong>PHP:</strong> <?= PHP_VERSION ?></li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li><strong>Tabla:</strong> configuracion_sistema</li>
                                    <li><strong>Configuraciones:</strong> <?= $totalConfigs ?? 'N/A' ?></li>
                                    <li><strong>Estado:</strong> <?= $tablaExiste ? 'Activo' : 'Pendiente' ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Enlaces de Navegación -->
                    <div class="text-center mt-4">
                        <a href="configuracion.php" class="btn btn-outline-primary me-2">
                            <i class="fas fa-cog"></i> Ir a Configuración
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                        <a href="../index.php" class="btn btn-outline-success" target="_blank">
                            <i class="fas fa-eye"></i> Ver Sitio
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
