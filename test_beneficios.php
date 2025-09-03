<?php
/**
 * PRUEBA DE BENEFICIOS - VESTITELA
 * 
 * Este archivo verifica que la sección de beneficios se vea correctamente
 * después de cambiar "Envío Gratis" por "Contáctanos"
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Beneficios - Vestitela</title>
    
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
        <h1 class="text-center mb-5">🧪 PRUEBA DE BENEFICIOS</h1>
        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>✅ Cambios Realizados</h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>❌ "Envío Gratis" eliminado</li>
                            <li>✅ "Contáctanos" agregado con icono de teléfono</li>
                            <li>✅ Enlace funcional a contacto.php</li>
                            <li>✅ Efectos hover mejorados</li>
                            <li>✅ Texto descriptivo: "Estamos aquí para ayudarte"</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>🔍 Verificación Visual</h5>
                    </div>
                    <div class="card-body">
                        <p>Ahora la sección de beneficios debería verse así:</p>
                        <ul>
                            <li><strong>1. Contáctanos</strong> - Icono de teléfono, enlace a contacto.php</li>
                            <li><strong>2. Garantía</strong> - Icono de escudo</li>
                            <li><strong>3. Soporte 24/7</strong> - Icono de auriculares</li>
                            <li><strong>4. Pagos Seguros</strong> - Icono de tarjeta de crédito</li>
                        </ul>
                        
                        <div class="alert alert-info">
                            <strong>Nota:</strong> La primera tarjeta ahora es clickeable y lleva a la página de contacto.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📱 Iconos Utilizados</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <i class="fi-rs-phone" style="font-size: 3rem; color: #3bb77e;"></i>
                                <p class="mt-2">Contáctanos</p>
                            </div>
                            <div class="col-md-3">
                                <i class="fi-rs-shield-check" style="font-size: 3rem; color: #3bb77e;"></i>
                                <p class="mt-2">Garantía</p>
                            </div>
                            <div class="col-md-3">
                                <i class="fi-rs-headphones" style="font-size: 3rem; color: #3bb77e;"></i>
                                <p class="mt-2">Soporte</p>
                            </div>
                            <div class="col-md-3">
                                <i class="fi-rs-credit-card" style="font-size: 3rem; color: #3bb77e;"></i>
                                <p class="mt-2">Pagos</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="index.php" class="btn btn-primary btn-lg">Ver Página Principal</a>
                <a href="contacto.php" class="btn btn-outline-secondary btn-lg ms-2">Ver Página de Contacto</a>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
