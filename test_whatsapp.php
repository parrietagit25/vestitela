<?php
/**
 * PRUEBA DEL BOTÓN DE WHATSAPP - VESTITELA
 * 
 * Este archivo verifica que el botón de WhatsApp flotante
 * se vea y funcione correctamente en el sitio
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba del Botón de WhatsApp - Vestitela</title>
    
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
        <h1 class="text-center mb-5">📱 PRUEBA DEL BOTÓN DE WHATSAPP</h1>
        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>✅ Características del Botón</h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>🎯 <strong>Posición:</strong> Flotante en la esquina inferior derecha</li>
                            <li>📱 <strong>Número:</strong> +507 3680-5249 (Panamá)</li>
                            <li>💬 <strong>Mensaje:</strong> "Hola Vestitela, me interesa saber más sobre sus productos"</li>
                            <li>🎨 <strong>Color:</strong> Verde oficial de WhatsApp (#25d366)</li>
                            <li>✨ <strong>Animaciones:</strong> Rebote y pulso continuo</li>
                            <li>📱 <strong>Responsive:</strong> Se adapta a móviles y escritorio</li>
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
                        <p>El botón de WhatsApp debería aparecer:</p>
                        <ul>
                            <li><strong>En escritorio:</strong> Esquina inferior derecha, con tooltip al hacer hover</li>
                            <li><strong>En móvil:</strong> Esquina inferior derecha, sin tooltip</li>
                            <li><strong>Animación:</strong> Rebote continuo y efecto de pulso</li>
                            <li><strong>Hover:</strong> Cambio de color y escala al pasar el mouse</li>
                        </ul>
                        
                        <div class="alert alert-info">
                            <strong>Nota:</strong> El botón está fijo en la pantalla, por lo que será visible en todas las páginas del sitio.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📋 Funcionalidad</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>✅ Al hacer clic:</h6>
                                <ul>
                                    <li>Abre WhatsApp Web o la app</li>
                                    <li>Pre-llena el mensaje personalizado</li>
                                    <li>Se abre en nueva pestaña</li>
                                    <li>Mantiene la página actual abierta</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>🔗 Enlace generado:</h6>
                                <code class="d-block p-2 bg-light">
                                    https://wa.me/50736805249?text=Hola%20Vestitela,%20me%20interesa%20saber%20más%20sobre%20sus%20productos
                                </code>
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
                        <h5>🎨 Estilos CSS Aplicados</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="p-3" style="background: #25d366; color: white; border-radius: 10px;">
                                    <strong>Color Principal</strong><br>
                                    #25d366
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3" style="background: #128c7e; color: white; border-radius: 10px;">
                                    <strong>Color Hover</strong><br>
                                    #128c7e
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3" style="background: #333; color: white; border-radius: 10px;">
                                    <strong>Tooltip</strong><br>
                                    #333
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-3" style="background: rgba(37, 211, 102, 0.3); color: #333; border-radius: 10px;">
                                    <strong>Efecto Pulse</strong><br>
                                    rgba(37, 211, 102, 0.3)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="index.php" class="btn btn-primary btn-lg">Ver Página Principal</a>
                <a href="footer.php" class="btn btn-outline-secondary btn-lg ms-2">Ver Código del Footer</a>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-warning">
                    <h6>⚠️ Importante:</h6>
                    <p class="mb-0">
                        Para que el botón funcione correctamente, asegúrate de que Font Awesome esté cargado en todas las páginas. 
                        El botón usa la clase <code>fab fa-whatsapp</code> para mostrar el ícono de WhatsApp.
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
