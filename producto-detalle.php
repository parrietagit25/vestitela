<?php 
/**
 * DETALLE DE PRODUCTO - VESTITELA
 * 
 * Muestra la información completa de un producto específico
 */

// Habilitar reporte de errores para debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Incluir configuración de base de datos
require_once 'config/database.php';
require_once 'includes/ConfiguracionSistema.php';

// Inicializar la configuración del sistema
$configSistema = ConfiguracionSistema::getInstance();

// Función para obtener URL de imagen del producto
function getProductImageUrl($imagen) {
    if (empty($imagen)) {
        return 'assets/imgs/shop/default.png';
    }
    
    // Si es una URL completa, devolverla tal como está
    if (filter_var($imagen, FILTER_VALIDATE_URL)) {
        return $imagen;
    }
    
    // Si es una ruta relativa desde uploads/productos/, devolverla tal como está
    if (strpos($imagen, 'uploads/productos/') === 0) {
        return $imagen;
    }
    
    // Si es solo el nombre del archivo, construir la ruta
    return 'assets/imgs/products/' . $imagen;
}

try {
    // Obtener ID del producto de la URL
    $productoId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if (!$productoId) {
        header('Location: index.php');
        exit;
    }

    // Conectar a la base de datos
    $pdo = connectDatabase();
    if (!$pdo) {
        throw new Exception('Error de conexión a la base de datos');
    }

    // Obtener información del producto
    $stmt = $pdo->prepare("
        SELECT 
            p.*,
            c.nombre as categoria_nombre
        FROM productos p
        LEFT JOIN categorias c ON p.categoria = c.nombre
        WHERE p.id = ? AND p.status = 'activo'
    ");
    $stmt->execute([$productoId]);
    $producto = $stmt->fetch();

    if (!$producto) {
        header('Location: index.php');
        exit;
    }

    // Obtener todas las imágenes del producto
    $stmt = $pdo->prepare("
        SELECT * FROM imagenes_productos 
        WHERE producto_id = ? 
        ORDER BY orden ASC, fecha_creacion ASC
    ");
    $stmt->execute([$productoId]);
    $imagenes = $stmt->fetchAll();

    // Obtener productos relacionados (misma categoría)
    $stmt = $pdo->prepare("
        SELECT 
            p.id,
            p.nombre,
            p.precio,
            p.imagen_principal,
            p.destacado
        FROM productos p
        WHERE p.status = 'activo' 
        AND p.categoria = ? 
        AND p.id != ?
        ORDER BY p.destacado DESC, p.fecha_creacion DESC
        LIMIT 4
    ");
    $stmt->execute([$producto['categoria'], $productoId]);
    $productosRelacionados = $stmt->fetchAll();

} catch (Exception $e) {
    // Log del error
    error_log("Error en producto-detalle.php: " . $e->getMessage());
    
    // Mostrar error amigable
    echo "<div style='text-align: center; padding: 50px; font-family: Arial, sans-serif;'>";
    echo "<h1>Error del Sistema</h1>";
    echo "<p>Lo sentimos, ha ocurrido un error al cargar el producto.</p>";
    echo "<p><a href='index.php'>← Volver al inicio</a></p>";
    echo "<details style='margin-top: 20px; text-align: left;'>";
    echo "<summary>Detalles del error (solo para desarrolladores)</summary>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    echo "</details>";
    echo "</div>";
    exit;
}
?>

<?php require_once 'head.php'; ?>
<?php require_once 'header.php'; ?>
<?php require_once 'menu.php'; ?>

<main class="main">
    <div class="page-header breadcrumb-wrap">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php" rel="nofollow">Inicio</a>
                <span></span> <?= htmlspecialchars($producto['categoria'] ?? 'Productos') ?>
                <span></span> <?= htmlspecialchars($producto['nombre']) ?>
            </div>
        </div>
    </div>
    
    <section class="mt-50 mb-50">
        <div class="container">
            <div class="row">
                <!-- Galería de Imágenes -->
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="product-gallery">
                        <?php if (!empty($imagenes)): ?>
                            <!-- Imagen Principal -->
                            <div class="main-image mb-3">
                                <img id="mainImage" 
                                     src="<?= getProductImageUrl($imagenes[0]['imagen_url']) ?>" 
                                     alt="<?= htmlspecialchars($producto['nombre']) ?>"
                                     class="img-fluid rounded" 
                                     style="width: 100%; height: 400px; object-fit: cover;">
                            </div>
                            
                            <!-- Miniaturas -->
                            <?php if (count($imagenes) > 1): ?>
                                <div class="thumbnails d-flex gap-2">
                                    <?php foreach ($imagenes as $imagen): ?>
                                        <div class="thumbnail-item">
                                            <img src="<?= getProductImageUrl($imagen['imagen_url']) ?>" 
                                                 alt="Miniatura" 
                                                 class="img-thumbnail cursor-pointer"
                                                 style="width: 80px; height: 80px; object-fit: cover;"
                                                 onclick="changeMainImage('<?= getProductImageUrl($imagen['imagen_url']) ?>')">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- Imagen por defecto -->
                            <div class="main-image mb-3">
                                <img src="<?= getProductImageUrl($producto['imagen_principal']) ?>" 
                                     alt="<?= htmlspecialchars($producto['nombre']) ?>"
                                     class="img-fluid rounded" 
                                     style="width: 100%; height: 400px; object-fit: cover;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Información del Producto -->
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="product-info">
                        <h1 class="product-title mb-3"><?= htmlspecialchars($producto['nombre']) ?></h1>
                        
                        <!-- Precio -->
                        <div class="product-price mb-3">
                            <span class="price-current h2 text-success">$<?= number_format($producto['precio'], 2) ?></span>
                        </div>
                        
                        <!-- Categoría -->
                        <?php if (!empty($producto['categoria'])): ?>
                            <div class="product-category mb-3">
                                <span class="badge bg-info"><?= htmlspecialchars($producto['categoria']) ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Descripción -->
                        <?php if (!empty($producto['descripcion'])): ?>
                            <div class="product-description mb-4">
                                <h5>Descripción</h5>
                                <p class="text-muted"><?= nl2br(htmlspecialchars($producto['descripcion'])) ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Stock -->
                        <div class="product-stock mb-3">
                            <span class="badge bg-<?= $producto['stock'] > 0 ? 'success' : 'danger' ?>">
                                <?= $producto['stock'] > 0 ? 'En Stock: ' . $producto['stock'] : 'Agotado' ?>
                            </span>
                        </div>
                        
                        <!-- Condiciones -->
                        <?php if (!empty($producto['condiciones'])): ?>
                            <div class="product-conditions mb-4">
                                <h6>Condiciones</h6>
                                <p class="text-muted small"><?= nl2br(htmlspecialchars($producto['condiciones'])) ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Botones de Acción -->
                        <div class="product-actions">
                            <a href="https://wa.me/<?= $configSistema->obtenerWhatsApp() ?>?text=Hola%20<?= urlencode($configSistema->obtener('nombre_empresa', 'Vestitela')) ?>!%20Me%20interesa%20este%20producto:%0A%0A🏷️%20<?= urlencode($producto['nombre']) ?>%0A💰%20Precio:%20$<?= number_format($producto['precio'], 2) ?>%0A📱%20Ver%20producto:%20<?= urlencode('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']) ?>%0A%0A¿Podrías%20darme%20más%20información?" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="btn btn-success btn-lg">
                                <i class="fab fa-whatsapp me-2"></i>Contactar por WhatsApp
                            </a>
                        </div>
                        
                        <!-- Información Adicional -->
                        <div class="product-meta mt-4">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">ID: <?= $producto['id'] ?></small>
                                </div>
                                <div class="col-6 text-end">
                                    <small class="text-muted">Código: PRD-<?= str_pad($producto['id'], 4, '0', STR_PAD_LEFT) ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Productos Relacionados -->
    <?php if (!empty($productosRelacionados)): ?>
    <section class="related-products mt-50 mb-50">
        <div class="container">
            <div class="section-title text-center mb-50">
                <h2>Productos Relacionados</h2>
                <p>También te pueden interesar estos productos</p>
            </div>
            <div class="row">
                <?php foreach ($productosRelacionados as $relacionado): ?>
                <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                    <div class="product-cart-wrap mb-30">
                        <div class="product-img-action-wrap">
                            <div class="product-img product-img-zoom">
                                <a href="producto-detalle.php?id=<?= $relacionado['id'] ?>">
                                    <img class="default-img" 
                                         src="<?= getProductImageUrl($relacionado['imagen_principal'] ?? '') ?>" 
                                         alt="<?= htmlspecialchars($relacionado['nombre']) ?>">
                                </a>
                            </div>
                            <?php if ($relacionado['destacado']): ?>
                            <div class="product-badge">
                                <span class="badge bg-warning">Destacado</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="product-content-wrap">
                            <h2><a href="producto-detalle.php?id=<?= $relacionado['id'] ?>"><?= htmlspecialchars($relacionado['nombre']) ?></a></h2>
                            <div class="product-price">
                                <span>$<?= number_format($relacionado['precio'], 2) ?></span>
                            </div>
                            <div class="product-action-1 show">
                                <a aria-label="Ver detalle" class="action-btn hover-up" href="producto-detalle.php?id=<?= $relacionado['id'] ?>">
                                    <i class="fi-rs-eye"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
</main>

<?php require_once 'footer.php'; ?>

<script>
// Función para cambiar la imagen principal
function changeMainImage(imageSrc) {
    document.getElementById('mainImage').src = imageSrc;
}

// Función para contactar al vendedor (ahora abre WhatsApp directamente)
function contactarVendedor() {
    // Esta función ya no es necesaria, pero se mantiene por compatibilidad
    // El botón ahora abre WhatsApp directamente
}

// Agregar clase cursor-pointer a las miniaturas
document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.thumbnail-item img');
    thumbnails.forEach(thumb => {
        thumb.style.cursor = 'pointer';
    });
});
</script>

<?php require_once 'foot.php'; ?>
