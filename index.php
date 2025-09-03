<?php
/**
 * PÁGINA PRINCIPAL DE VESTITELA
 * 
 * Esta página muestra los productos destacados y activos
 * desde la base de datos implementada
 */

// Incluir configuración de base de datos
require_once 'config/database.php';

// Incluir sistema de tracking de visitantes
require_once 'includes/visitor_tracker.php';

// Configurar entorno
define('ENVIRONMENT', 'development');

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

// Función para obtener productos destacados
function getProductosDestacados($pdo, $limit = 12) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                p.id,
                p.nombre,
                p.descripcion,
                p.precio,
                p.destacado,
                p.fecha_creacion,
                p.imagen_principal,
                p.categoria
            FROM productos p
            WHERE p.status = 'activo'
            ORDER BY p.destacado DESC, p.fecha_creacion DESC
            LIMIT ?
        ");
        
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo productos destacados: " . $e->getMessage());
        return [];
    }
}

// Función para obtener categorías principales
function getCategoriasPrincipales($pdo, $limit = 6) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                c.id,
                c.nombre,
                c.descripcion,
                c.imagen,
                c.orden
            FROM categorias c
            WHERE c.activa = 1
            ORDER BY c.orden ASC, c.nombre ASC
            LIMIT ?
        ");
        
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo categorías: " . $e->getMessage());
        return [];
    }
}

// Conectar a la base de datos
$pdo = connectDatabase();

// Obtener datos
$productos = [];
$categorias = [];

if ($pdo) {
    $productos = getProductosDestacados($pdo, 12);
    $categorias = getCategoriasPrincipales($pdo, 6);
} else {
    error_log("Error: No se pudo conectar a la base de datos en index.php");
}
?>

<?php require_once 'head.php'; ?>
<?php require_once 'header.php'; ?>
<?php require_once 'menu.php'; ?>

<main class="main">
    <!-- Hero Section
    <section class="hero-2 hero-3">
        <div class="hero-content">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6">
                        <h1 class="hero-title">Descubre las Mejores Ofertas</h1>
                        <p class="hero-subtitle">Encuentra productos increíbles a precios inigualables en Vestitela</p>
                        <div class="hero-btns">
                            <a href="#productos" class="btn btn-primary">Ver Productos</a>
                            <a href="como-funciona.php" class="btn btn-outline-primary">¿Cómo Funciona?</a>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="hero-image">
                            <img src="assets/imgs/hero/shopping.svg" alt="Vestitela - Ofertas y Descuentos">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

    <!-- Categorías Destacadas -->
    <?php if (!empty($categorias)): ?>
    <section class="category-section mt-50 mb-50">
        <div class="container">
            <div class="section-title text-center mb-50">
                <h2>Explora por Categorías</h2>
                <p>Encuentra lo que buscas organizado por categorías</p>
            </div>
            <div class="row justify-content-center">
                <?php foreach ($categorias as $categoria): ?>
                <div class="col-lg-2 col-md-3 col-4 col-6 mb-4">
                    <a href="productos-categoria.php?categoria=<?= urlencode($categoria['nombre']) ?>" 
                       class="text-decoration-none">
                        <div class="category-card text-center p-3 border rounded h-100 d-flex flex-column justify-content-center">
                            <div class="category-icon mb-2">
                                <i class="fi-rs-shopping-bag" style="font-size: 2rem; color: #3bb77e;"></i>
                            </div>
                            <h6 class="mb-1 text-dark"><?= htmlspecialchars($categoria['nombre']) ?></h6>
                            <span class="badge bg-primary btn-sm">Ver productos</span>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Productos Destacados -->
    <section id="productos" class="mt-50 mb-50">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="shop-product-fillter">
                        <div class="totall-product">
                            <p>Encontramos <strong class="text-brand"><?= count($productos) ?></strong> productos para ti!</p>
                        </div>
                        <div class="sort-by-product-area">
                            <div class="sort-by-cover mr-10">
                                <div class="sort-by-product-wrap">
                                    <div class="sort-by">
                                        <span><i class="fi-rs-apps"></i>Mostrar:</span>
                                    </div>
                                    <div class="sort-by-dropdown-wrap">
                                        <span>12 <i class="fi-rs-angle-small-down"></i></span>
                                    </div>
                                </div>
                            </div>
                            <div class="sort-by-cover">
                                <div class="sort-by-product-wrap">
                                    <div class="sort-by">
                                        <span><i class="fi-rs-apps-sort"></i>Ordenar por:</span>
                                    </div>
                                    <div class="sort-by-dropdown-wrap">
                                        <span>Destacados <i class="fi-rs-angle-small-down"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (empty($productos)): ?>
                        <!-- Mensaje cuando no hay productos -->
                        <div class="row">
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="fi-rs-box" style="font-size: 4rem; color: #ccc;"></i>
                                    <h3 class="mt-3">No hay productos disponibles</h3>
                                    <p class="text-muted">Por el momento no tenemos productos para mostrar. ¡Vuelve pronto!</p>
                                    <a href="#" class="btn btn-primary">Ver más tarde</a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Grid de productos -->
                        <div class="row product-grid-4">
                            <?php foreach ($productos as $producto): ?>
                            <div class="col-lg-3 col-md-4 col-12 col-sm-6">
                                <div class="product-cart-wrap mb-30">
                                    <div class="product-img-action-wrap">
                                        <div class="product-img product-img-zoom">
                                            <a href="producto-detalle.php?id=<?= $producto['id'] ?>">
                                                <img class="default-img" src="<?= getProductImageUrl($producto['imagen_principal'] ?? '') ?>" alt="<?= htmlspecialchars($producto['nombre']) ?>">
                                            </a>
                                        </div>
                                        <?php if ($producto['destacado']): ?>
                                        <div class="product-badge">
                                            <span class="badge bg-warning">Destacado</span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="product-content-wrap">
                                        <h2><a href="producto-detalle.php?id=<?= $producto['id'] ?>"><?= htmlspecialchars($producto['nombre']) ?></a></h2>
                                        <div class="product-price">
                                            <span>$<?= number_format($producto['precio'], 2) ?></span>
                                        </div>
                                        <?php if (!empty($producto['categoria'])): ?>
                                        <div class="product-category mb-2">
                                            <small class="text-muted"><?= htmlspecialchars($producto['categoria']) ?></small>
                                        </div>
                                        <?php endif; ?>
                                        <div class="product-action-1 show">
                                            <a aria-label="Ver detalle" class="action-btn hover-up" href="producto-detalle.php?id=<?= $producto['id'] ?>">
                                                <i class="fi-rs-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Botón Ver Más -->
                        <div class="row mt-50">
                            <div class="col-12 text-center">
                                <a href="productos.php" class="btn btn-primary btn-lg">Ver Todos los Productos</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Sección de Beneficios -->
    <section class="benefits-section bg-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <a href="contacto.php" class="text-decoration-none">
                        <div class="benefit-card text-center">
                            <div class="benefit-icon mb-3">
                                <i class="fi-rs-headphones" style="font-size: 2.5rem; color: #3bb77e;"></i>
                            </div>
                            <h5>Contáctanos</h5>
                            <p class="text-muted">Estamos aquí para ayudarte</p>
                        </div>
                    </a>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="benefit-card text-center">
                        <div class="benefit-icon mb-3">
                            <i class="fi-rs-shield-check" style="font-size: 2.5rem; color: #3bb77e;"></i>
                        </div>
                        <h5>Garantía</h5>
                        <p class="text-muted">30 días de garantía en todos los productos</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="benefit-card text-center">
                        <div class="benefit-icon mb-3">
                            <i class="fi-rs-headphones" style="font-size: 2.5rem; color: #3bb77e;"></i>
                        </div>
                        <h5>Soporte 24/7</h5>
                        <p class="text-muted">Atención al cliente disponible todo el día</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12 mb-4">
                    <div class="benefit-card text-center">
                        <div class="benefit-icon mb-3">
                            <i class="fi-rs-credit-card" style="font-size: 2.5rem; color: #3bb77e;"></i>
                        </div>
                        <h5>Pagos Seguros</h5>
                        <p class="text-muted">Múltiples métodos de pago disponibles</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <style>
        /* Estilos para las categorías */
        .category-card {
            background: white;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid #e9ecef !important;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            border-color: #3bb77e !important;
        }
        
        .category-card:hover .category-icon i {
            color: #3bb77e !important;
            transform: scale(1.1);
        }
        
        .category-card:hover .badge {
            background: #3bb77e !important;
        }
        
        .category-icon i {
            transition: all 0.3s ease;
        }
        
        .category-card h6 {
            font-size: 0.9rem;
            font-weight: 600;
            line-height: 1.2;
        }
        
        .category-card .badge {
            font-size: 0.7rem;
            padding: 0.4rem 0.6rem;
            transition: all 0.3s ease;
        }
        
        /* Responsive para categorías */
        @media (max-width: 768px) {
            .category-card {
                padding: 1rem !important;
            }
            
            .category-card h6 {
                font-size: 0.8rem;
            }
            
            .category-card .badge {
                font-size: 0.65rem;
                padding: 0.3rem 0.5rem;
            }
        }
        
        /* Estilos generales para productos */
        .product-cart-wrap {
            border: 1px solid #e9ecef;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .product-cart-wrap:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .product-img-zoom img {
            transition: transform 0.3s ease;
        }
        
        .product-cart-wrap:hover .product-img-zoom img {
            transform: scale(1.05);
        }
        
        .product-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #3bb77e;
        }
        
        .benefit-card {
            background: white;
            padding: 30px 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        
        .benefit-card:hover {
            transform: translateY(-5px);
        }
        
        /* Estilos especiales para la tarjeta de contacto */
        .benefit-card a:hover .benefit-card {
            transform: translateY(-5px);
        }
        
        .benefit-card a:hover .benefit-icon i {
            color: #2d8f5f !important;
            transform: scale(1.1);
        }
        
        .benefit-card a:hover h5 {
            color: #2d8f5f !important;
        }
        
        .btn-primary {
            background: #3bb77e;
            border-color: #3bb77e;
        }
        
        .btn-primary:hover {
            background: #2d8f5f;
            border-color: #2d8f5f;
        }
    </style>
</main>

<?php require_once 'footer.php'; ?>

<!-- Preloader Start -->
<div id="preloader-active">
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-inner position-relative">
            <div class="text-center">
                <h5 class="mb-5">Cargando...</h5>
                <div class="loader">
                    <div class="bar bar1"></div>
                    <div class="bar bar2"></div>
                    <div class="bar bar3"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'foot.php'; ?>