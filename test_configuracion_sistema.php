<?php
/**
 * PRUEBA DEL SISTEMA DE CONFIGURACIÓN - VESTITELA
 * 
 * Este archivo verifica que el sistema de configuración
 * funcione correctamente y muestre los valores configurados
 */

require_once 'includes/ConfiguracionSistema.php';

$configSistema = ConfiguracionSistema::getInstance();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba del Sistema de Configuración - Vestitela</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome-free/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .config-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #3498db;
        }
        .config-value {
            background: #e9ecef;
            padding: 8px 12px;
            border-radius: 5px;
            font-family: monospace;
            font-weight: bold;
        }
        .config-description {
            color: #6c757d;
            font-size: 0.9em;
            margin-top: 5px;
        }
        .status-success {
            border-left-color: #28a745;
        }
        .status-warning {
            border-left-color: #ffc107;
        }
        .status-danger {
            border-left-color: #dc3545;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">⚙️ PRUEBA DEL SISTEMA DE CONFIGURACIÓN</h1>
        
        <!-- Estado del Sistema -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <h6>🔍 Estado del Sistema:</h6>
                    <ul class="mb-0">
                        <li><strong>Clase cargada:</strong> <?= class_exists('ConfiguracionSistema') ? '✅ Sí' : '❌ No' ?></li>
                        <li><strong>Instancia creada:</strong> <?= $configSistema ? '✅ Sí' : '❌ No' ?></li>
                        <li><strong>Configuraciones cargadas:</strong> <?= count($configSistema->obtenerTodas()) ?> elementos</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Configuraciones de Contacto -->
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="text-primary mb-3">📞 Configuraciones de Contacto</h3>
            </div>
            
            <div class="col-md-6">
                <div class="config-card status-success">
                    <h5>📱 Teléfono Principal</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtenerTelefonoPrincipal()) ?></div>
                    <div class="config-description">
                        Este número aparecerá en el header, footer y botón de WhatsApp
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="config-card status-success">
                    <h5>💬 Número de WhatsApp</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtenerWhatsApp()) ?></div>
                    <div class="config-description">
                        Número para el botón flotante de WhatsApp
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="config-card">
                    <h5>✉️ Email Principal</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtenerEmailPrincipal()) ?></div>
                    <div class="config-description">
                        Email de contacto principal
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="config-card">
                    <h5>📍 Dirección Principal</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtenerDireccionPrincipal()) ?></div>
                    <div class="config-description">
                        Dirección física del negocio
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="config-card">
                    <h5>🕒 Horario de Atención</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtenerHorarioAtencion()) ?></div>
                    <div class="config-description">
                        Horarios de atención al cliente
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Configuraciones de Empresa -->
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="text-primary mb-3">🏢 Configuraciones de Empresa</h3>
            </div>
            
            <div class="col-md-6">
                <div class="config-card">
                    <h5>🏢 Nombre de la Empresa</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtenerNombreEmpresa()) ?></div>
                    <div class="config-description">
                        Nombre oficial de la empresa
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="config-card">
                    <h5>💬 Slogan de la Empresa</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtenerSloganEmpresa()) ?></div>
                    <div class="config-description">
                        Lema o frase de la empresa
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="config-card">
                    <h5>💰 Moneda Principal</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtener('moneda', 'USD')) ?></div>
                    <div class="config-description">
                        Moneda principal del sitio
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Configuraciones del Sistema -->
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="text-primary mb-3">⚙️ Configuraciones del Sistema</h3>
            </div>
            
            <div class="col-md-4">
                <div class="config-card">
                    <h5>💸 Impuesto (%)</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtener('impuesto_porcentaje', '7')) ?>%</div>
                    <div class="config-description">
                        Porcentaje de impuesto aplicable
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="config-card">
                    <h5>🚚 Envío Gratis</h5>
                    <div class="config-value">$<?= htmlspecialchars($configSistema->obtener('envio_gratis_minimo', '50')) ?></div>
                    <div class="config-description">
                        Monto mínimo para envío gratis
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="config-card">
                    <h5>🔄 Devoluciones</h5>
                    <div class="config-value"><?= htmlspecialchars($configSistema->obtener('politica_devolucion_dias', '30')) ?> días</div>
                    <div class="config-description">
                        Días permitidos para devoluciones
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Redes Sociales -->
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="text-primary mb-3">📱 Redes Sociales</h3>
            </div>
            
            <div class="col-md-4">
                <div class="config-card">
                    <h5>📘 Facebook</h5>
                    <div class="config-value">
                        <?php $facebook = $configSistema->obtener('redes_sociales_facebook'); ?>
                        <?php if ($facebook): ?>
                            <a href="<?= htmlspecialchars($facebook) ?>" target="_blank" class="text-decoration-none">
                                <?= htmlspecialchars($facebook) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">No configurado</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="config-card">
                    <h5>📷 Instagram</h5>
                    <div class="config-value">
                        <?php $instagram = $configSistema->obtener('redes_sociales_instagram'); ?>
                        <?php if ($instagram): ?>
                            <a href="<?= htmlspecialchars($instagram) ?>" target="_blank" class="text-decoration-none">
                                <?= htmlspecialchars($instagram) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">No configurado</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="config-card">
                    <h5>🐦 Twitter</h5>
                    <div class="config-value">
                        <?php $twitter = $configSistema->obtener('redes_sociales_twitter'); ?>
                        <?php if ($twitter): ?>
                            <a href="<?= htmlspecialchars($twitter) ?>" target="_blank" class="text-decoration-none">
                                <?= htmlspecialchars($twitter) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted">No configurado</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Funciones Helper -->
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="text-primary mb-3">🔧 Funciones Helper</h3>
                
                <div class="card">
                    <div class="card-header">
                        <h5>Prueba de Funciones Helper</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Función obtenerTelefonoPrincipal():</h6>
                                <div class="config-value"><?= obtenerTelefonoPrincipal() ?></div>
                            </div>
                            <div class="col-md-6">
                                <h6>Función obtenerWhatsApp():</h6>
                                <div class="config-value"><?= obtenerWhatsApp() ?></div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <h6>Función obtenerConfiguracion('nombre_empresa'):</h6>
                                <div class="config-value"><?= obtenerConfiguracion('nombre_empresa', 'No configurado') ?></div>
                            </div>
                            <div class="col-md-6">
                                <h6>Función obtenerConfiguracion('moneda'):</h6>
                                <div class="config-value"><?= obtenerConfiguracion('moneda', 'No configurado') ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Enlaces de Navegación -->
        <div class="row mt-4 mb-4">
            <div class="col-12 text-center">
                <a href="admin/configuracion.php" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-cog"></i> Panel de Configuración
                </a>
                <a href="index.php" class="btn btn-outline-secondary btn-lg me-2">
                    <i class="fas fa-home"></i> Página Principal
                </a>
                <a href="admin/index.php" class="btn btn-outline-info btn-lg">
                    <i class="fas fa-tachometer-alt"></i> Panel Admin
                </a>
            </div>
        </div>
        
        <!-- Información Técnica -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-warning">
                    <h6>💡 Información Técnica:</h6>
                    <ul class="mb-0">
                        <li><strong>Patrón de Diseño:</strong> Singleton para la clase de configuración</li>
                        <li><strong>Almacenamiento:</strong> Base de datos MySQL con tabla configuracion_sistema</li>
                        <li><strong>Caché:</strong> Configuraciones cargadas en memoria para mejor rendimiento</li>
                        <li><strong>Funciones Helper:</strong> Funciones globales para acceso rápido</li>
                        <li><strong>Validación:</strong> Conversión automática de tipos según la configuración</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
