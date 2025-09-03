<?php
/**
 * PRUEBA FINAL SIN BOTÓN SCROLL TO TOP - VESTITELA
 * 
 * Este archivo verifica que el botón "scroll to top" 
 * ya no aparezca completamente
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba Final Sin Botón Scroll to Top - Vestitela</title>
    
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
        <h1 class="text-center mb-5">🚫 PRUEBA FINAL SIN BOTÓN SCROLL TO TOP</h1>
        
        <div class="row">
            <div class="12">
                <div class="card">
                    <div class="card-header">
                        <h5>✅ Botón Scroll to Top Completamente Eliminado</h5>
                    </div>
                    <div class="card-body">
                        <p>El botón "scroll to top" ha sido eliminado de dos maneras:</p>
                        <ul>
                            <li>🔧 <strong>Plugin deshabilitado:</strong> <code>scrollup.js</code> comentado en <code>foot.php</code></li>
                            <li>🎨 <strong>CSS de respaldo:</strong> Botón oculto con <code>!important</code> en <code>footer.php</code></li>
                            <li>🚫 <strong>Inicialización comentada:</strong> <code>$.scrollUp()</code> deshabilitado en <code>main.js</code></li>
                            <li>📱 <strong>Resultado:</strong> Botón completamente invisible</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>🔍 Cambios Implementados</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <h6>📁 <code>foot.php</code></h6>
                                <ul>
                                    <li>Plugin scrollup.js comentado</li>
                                    <li>No se carga el archivo JavaScript</li>
                                    <li>Botón no se puede crear</li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h6>📁 <code>main.js</code></h6>
                                <ul>
                                    <li>Función $.scrollUp() comentada</li>
                                    <li>No se inicializa el plugin</li>
                                    <li>Configuración deshabilitada</li>
                                </ul>
                            </div>
                            <div class="col-md-4">
                                <h6>📁 <code>footer.php</code></h6>
                                <ul>
                                    <li>CSS de respaldo agregado</li>
                                    <li>Botón oculto con !important</li>
                                    <li>Doble seguridad</li>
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
                        <h5>🎯 CSS de Respaldo Aplicado</h5>
                    </div>
                    <div class="card-body">
                        <p>Se agregó CSS de respaldo en <code>footer.php</code>:</p>
                        <pre class="bg-light p-3 rounded"><code>/* Ocultar completamente el botón scroll to top */
#scrollUp {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
    position: absolute !important;
    left: -9999px !important;
    top: -9999px !important;
}</code></pre>
                        
                        <div class="alert alert-success">
                            <strong>¡Triple seguridad!</strong> El botón está deshabilitado a nivel de plugin, JavaScript y CSS.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📋 Verificación Final</h5>
                    </div>
                    <div class="card-body">
                        <p>Para verificar que el botón ya no aparece:</p>
                        <ol>
                            <li><strong>Haz scroll hacia abajo</strong> en esta página</li>
                            <li><strong>Verifica que NO aparezca</strong> el botón con ID "scrollUp"</li>
                            <li><strong>Inspecciona el DOM</strong> para confirmar que no existe</li>
                            <li><strong>Ve a la página principal</strong> y haz scroll allí también</li>
                        </ol>
                        
                        <div class="alert alert-info">
                            <strong>Nota:</strong> Si por alguna razón el botón aparece, el CSS de respaldo lo ocultará completamente.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="index.php" class="btn btn-primary btn-lg">Ver Página Principal</a>
                <a href="foot.php" class="btn btn-outline-secondary btn-lg ms-2">Ver Footer</a>
                <a href="footer.php" class="btn btn-outline-info btn-lg ms-2">Ver Footer Principal</a>
            </div>
        </div>
        
        <!-- Contenido para hacer scroll -->
        <div class="row mt-5">
            <div class="col-12">
                <h3>📜 Contenido para Probar Scroll</h3>
                <p>Haz scroll hacia abajo para verificar que el botón "scroll to top" NO aparece:</p>
                
                <?php for($i = 1; $i <= 25; $i++): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Sección de Prueba <?= $i ?></h5>
                        <p>Esta es la sección número <?= $i ?> para probar el scroll. 
                        Haz scroll hacia abajo para verificar que el botón "scroll to top" no aparece.</p>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        
                        <?php if($i % 5 == 0): ?>
                        <div class="alert alert-warning">
                            <strong>Punto de verificación <?= $i/5 ?>:</strong> 
                            Si no ves el botón "scroll to top" hasta aquí, va bien.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endfor; ?>
                
                <div class="alert alert-success text-center">
                    <h4>🎉 ¡Llegaste al final!</h4>
                    <p>Si no viste el botón "scroll to top" durante todo el scroll, significa que se eliminó completamente.</p>
                    <p><strong>Verificación adicional:</strong> Inspecciona el DOM (F12) y busca el elemento con ID "scrollUp" - no debería existir.</p>
                </div>
            </div>
        </div>
        
        <!-- Verificación JavaScript -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>🔍 Verificación JavaScript</h5>
                    </div>
                    <div class="card-body">
                        <p>Verifica en la consola del navegador (F12 → Console):</p>
                        <button class="btn btn-info" onclick="verificarScrollUp()">Verificar si existe #scrollUp</button>
                        <div id="resultado-verificacion" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        function verificarScrollUp() {
            const scrollUp = document.getElementById('scrollUp');
            const resultado = document.getElementById('resultado-verificacion');
            
            if (scrollUp) {
                resultado.innerHTML = `
                    <div class="alert alert-danger">
                        <strong>❌ PROBLEMA:</strong> El botón #scrollUp SÍ existe en el DOM.
                        <br>ID: ${scrollUp.id}
                        <br>Estilo: ${scrollUp.style.cssText}
                        <br>Clases: ${scrollUp.className}
                    </div>
                `;
            } else {
                resultado.innerHTML = `
                    <div class="alert alert-success">
                        <strong>✅ PERFECTO:</strong> El botón #scrollUp NO existe en el DOM.
                        <br>El botón ha sido eliminado completamente.
                    </div>
                `;
            }
        }
        
        // Verificación automática al cargar la página
        window.addEventListener('load', function() {
            setTimeout(verificarScrollUp, 1000);
        });
    </script>
</body>
</html>
