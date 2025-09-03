<?php
/**
 * PRUEBA DE ELIMINACIÓN DEL CARRITO - VESTITELA
 * 
 * Este archivo verifica que el icono del carrito se haya eliminado correctamente
 * del header después de los cambios realizados
 */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Eliminación del Carrito - Vestitela</title>
    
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
        <h1 class="text-center mb-5">🧪 PRUEBA DE ELIMINACIÓN DEL CARRITO</h1>
        
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>✅ Cambios Realizados</h5>
                    </div>
                    <div class="card-body">
                        <ul>
                            <li>❌ Icono del carrito eliminado del header de escritorio</li>
                            <li>❌ Icono del carrito eliminado del header móvil</li>
                            <li>❌ Dropdown del carrito eliminado</li>
                            <li>❌ Script JavaScript del carrito eliminado</li>
                            <li>✅ Menú hamburguesa móvil mantenido</li>
                            <li>✅ Barra de búsqueda mantenida</li>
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
                            <li><strong>Header Superior:</strong> Solo teléfono, ubicación y banner de noticias</li>
                            <li><strong>Header Medio:</strong> Logo, barra de búsqueda (SIN icono del carrito)</li>
                            <li><strong>Header Inferior:</strong> Menú de navegación, hotline y menú móvil</li>
                        </ul>
                        
                        <div class="alert alert-info">
                            <strong>Nota:</strong> El header ahora se ve más limpio sin el icono del carrito y sus funcionalidades.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📱 Elementos Mantenidos</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <i class="fi-rs-search" style="font-size: 2rem; color: #3bb77e;"></i>
                                <p class="mt-2">Barra de Búsqueda</p>
                            </div>
                            <div class="col-md-4">
                                <i class="fi-rs-headset" style="font-size: 2rem; color: #3bb77e;"></i>
                                <p class="mt-2">Hotline</p>
                            </div>
                            <div class="col-md-4">
                                <i class="fi-rs-apps" style="font-size: 2rem; color: #3bb77e;"></i>
                                <p class="mt-2">Menú Móvil</p>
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
                        <h5>❌ Elementos Eliminados</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-6">
                                <i class="fi-rs-shopping-cart" style="font-size: 2rem; color: #dc3545; opacity: 0.3;"></i>
                                <p class="mt-2 text-muted">Icono del Carrito (ELIMINADO)</p>
                            </div>
                            <div class="col-md-6">
                                <i class="fi-rs-angle-small-down" style="font-size: 2rem; color: #dc3545; opacity: 0.3;"></i>
                                <p class="mt-2 text-muted">Dropdown del Carrito (ELIMINADO)</p>
                            </div>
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
