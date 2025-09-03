<?php
/**
 * PRUEBA DEL HEADER CON PROMOCIÓN DE TELAS - VESTITELA
 * 
 * Este archivo verifica que el header ahora muestre
 * una promoción alusiva a la venta de telas
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba del Header con Promoción de Telas - Vestitela</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome-free/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Evara Icons -->
    <link href="assets/fonts/uicons-regular-straight.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/main.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">🎨 PRUEBA DEL HEADER CON PROMOCIÓN DE TELAS</h1>
        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>✅ Promoción de Telas Implementada</h5>
                    </div>
                    <div class="card-body">
                        <p>Se ha cambiado la promoción del header para que sea más alusiva a la venta de telas:</p>
                        <ul>
                            <li>🔧 <strong>Archivo modificado:</strong> <code>header.php</code></li>
                            <li>📝 <strong>Texto anterior:</strong> Promociones genéricas de dispositivos y joyería</li>
                            <li>🎯 <strong>Texto nuevo:</strong> Promoción específica de telas con descuento</li>
                            <li>📱 <strong>Ubicación:</strong> Header superior (header-top)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>🔍 Cambio Realizado</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>❌ Antes (Promociones genéricas):</h6>
                                <ul>
                                    <li>"Get great devices up to 50% off View details"</li>
                                    <li>"Supper Value Deals - Save more with coupons"</li>
                                    <li>"Trendy 25silver jewelry, save up 35% off today Shop now"</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>✅ Ahora (Promoción de telas):</h6>
                                <ul>
                                    <li>"🎨 <strong>Telas de Calidad Premium</strong> - Hasta 40% de descuento en toda nuestra colección de telas para confección y decoración <a href='index.php'>Ver ofertas</a>"</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>🎯 Características de la Nueva Promoción</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                                    <strong>🎨 Emoji</strong><br>
                                    Icono de paleta de colores
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                                    <strong>📝 Texto</strong><br>
                                    "Telas de Calidad Premium"
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                                    <strong>💰 Descuento</strong><br>
                                    "Hasta 40% de descuento"
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3" style="background: #f8f9fa; border-radius: 10px;">
                                    <strong>🔗 Enlace</strong><br>
                                    "Ver ofertas" → index.php
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📋 Verificación</h5>
                    </div>
                    <div class="card-body">
                        <p>Para verificar que el cambio se vea correctamente:</p>
                        <ol>
                            <li><strong>Ve a la página principal:</strong> <code>index.php</code></li>
                            <li><strong>Observa el header superior:</strong> Debería mostrar la promoción de telas</li>
                            <li><strong>Verifica el texto:</strong> "🎨 Telas de Calidad Premium - Hasta 40% de descuento..."</li>
                            <li><strong>Prueba el enlace:</strong> "Ver ofertas" debería llevar a index.php</li>
                        </ol>
                        
                        <div class="alert alert-info">
                            <strong>Nota:</strong> La promoción aparece en el header superior (header-top) que solo es visible en pantallas grandes (d-none d-lg-block).
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="index.php" class="btn btn-primary btn-lg">Ver Página Principal</a>
                <a href="header.php" class="btn btn-outline-secondary btn-lg ms-2">Ver Código del Header</a>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-success">
                    <h6>💡 Beneficios del Cambio:</h6>
                    <ul class="mb-0">
                        <li><strong>Relevancia:</strong> Promoción específica para el negocio de telas</li>
                        <li><strong>Claridad:</strong> Mensaje claro sobre el producto principal</li>
                        <li><strong>Atracción:</strong> Descuento atractivo del 40%</li>
                        <li><strong>Acción:</strong> Enlace directo para ver las ofertas</li>
                        <li><strong>Unificación:</strong> Una sola promoción en lugar de tres genéricas</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
