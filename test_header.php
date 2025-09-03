<?php
/**
 * PRUEBA DEL HEADER - VESTITELA
 * 
 * Este archivo verifica que el header se vea correctamente
 * después de eliminar el selector de idioma y login
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba del Header - Vestitela</title>
    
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
        <h1 class="text-center mb-5">🧪 PRUEBA DEL HEADER</h1>
        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>✅ Cambios Realizados</h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>❌ Selector de idioma "English" eliminado</li>
                            <li>❌ Enlace "Log In / Sign Up" eliminado</li>
                            <li>✅ Grid de Bootstrap ajustado (col-xl-4 + col-xl-8)</li>
                            <li>✅ Información de contacto mantenida</li>
                            <li>✅ Banner de noticias mantenido</li>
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
                        <p>Ahora el header debería verse así:</p>
                        <ul>
                            <li><strong>Izquierda:</strong> Teléfono y ubicación</li>
                            <li><strong>Centro:</strong> Banner de noticias</li>
                            <li><strong>Derecha:</strong> Nada (eliminado)</li>
                        </ul>
                        
                        <div class="alert alert-info">
                            <strong>Nota:</strong> El header ahora tiene solo 2 columnas en lugar de 3, 
                            lo que debería dar más espacio al banner de noticias.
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
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
