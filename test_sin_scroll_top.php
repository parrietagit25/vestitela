<?php
/**
 * PRUEBA SIN BOTÓN SCROLL TO TOP - VESTITELA
 * 
 * Este archivo verifica que el botón "scroll to top" 
 * ya no aparezca al hacer scroll
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Sin Botón Scroll to Top - Vestitela</title>
    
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
        <h1 class="text-center mb-5">🚫 PRUEBA SIN BOTÓN SCROLL TO TOP</h1>
        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>✅ Botón Scroll to Top Eliminado</h5>
                    </div>
                    <div class="card-body">
                        <p>El botón "scroll to top" que aparecía al hacer scroll hacia abajo ha sido eliminado.</p>
                        <ul>
                            <li>🔧 <strong>Archivo modificado:</strong> <code>assets/js/main.js</code></li>
                            <li>🚫 <strong>Función deshabilitada:</strong> <code>$.scrollUp()</code></li>
                            <li>📱 <strong>Resultado:</strong> No aparecerá el botón al hacer scroll</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>🔍 Instrucciones de Prueba</h5>
                    </div>
                    <div class="card-body">
                        <p>Para verificar que el botón ya no aparece:</p>
                        <ol>
                            <li><strong>Haz scroll hacia abajo</strong> en esta página</li>
                            <li><strong>Verifica que NO aparezca</strong> el botón con flecha hacia arriba</li>
                            <li><strong>Ve a la página principal</strong> y haz scroll allí también</li>
                            <li><strong>Confirma que el botón</strong> no aparece en ninguna parte</li>
                        </ol>
                        
                        <div class="alert alert-info">
                            <strong>Nota:</strong> El botón "scroll to top" era el que aparecía en la esquina inferior derecha 
                            con una flecha hacia arriba cuando hacías scroll hacia abajo.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📋 Cambios Realizados</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>❌ Antes (Con botón):</h6>
                                <ul>
                                    <li>Botón aparecía al hacer scroll</li>
                                    <li>Flecha hacia arriba visible</li>
                                    <li>Funcionalidad de scroll to top activa</li>
                                    <li>Plugin scrollup.js funcionando</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>✅ Ahora (Sin botón):</h6>
                                <ul>
                                    <li>Botón NO aparece al hacer scroll</li>
                                    <li>Sin flecha hacia arriba</li>
                                    <li>Funcionalidad de scroll to top deshabilitada</li>
                                    <li>Plugin scrollup.js desactivado</li>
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
                        <h5>🎯 Código Modificado</h5>
                    </div>
                    <div class="card-body">
                        <p>En el archivo <code>assets/js/main.js</code> se comentó la función:</p>
                        <pre class="bg-light p-3 rounded"><code>/*------ ScrollUp -------- */
// Botón scroll to top deshabilitado
// $.scrollUp({
//     scrollText: '&lt;i class="fi-rs-arrow-up"&gt;&lt;/i&gt;',
//     easingType: 'linear',
//     scrollSpeed: 900,
//     animation: 'fade'
// });</code></pre>
                        
                        <div class="alert alert-warning">
                            <strong>Importante:</strong> El archivo <code>scrollup.js</code> sigue incluido en <code>foot.php</code>, 
                            pero no se ejecuta porque la inicialización está comentada.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="index.php" class="btn btn-primary btn-lg">Ver Página Principal</a>
                <a href="assets/js/main.js" class="btn btn-outline-secondary btn-lg ms-2">Ver Código Modificado</a>
            </div>
        </div>
        
        <!-- Contenido para hacer scroll -->
        <div class="row mt-5">
            <div class="col-12">
                <h3>📜 Contenido para Probar Scroll</h3>
                <p>Haz scroll hacia abajo para verificar que el botón "scroll to top" no aparece:</p>
                
                <?php for($i = 1; $i <= 20; $i++): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Sección de Prueba <?= $i ?></h5>
                        <p>Esta es la sección número <?= $i ?> para probar el scroll. 
                        Haz scroll hacia abajo para verificar que el botón "scroll to top" no aparece.</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    </div>
                </div>
                <?php endfor; ?>
                
                <div class="alert alert-success text-center">
                    <h4>🎉 ¡Llegaste al final!</h4>
                    <p>Si no viste el botón "scroll to top" durante todo el scroll, significa que se eliminó correctamente.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
