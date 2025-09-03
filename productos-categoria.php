<?php
/**
 * PRODUCTOS POR CATEGORÍA - VESTITELA
 * 
 * Muestra todos los productos de una categoría específica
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

// Función para obtener productos por categoría
function getProductosPorCategoria($pdo, $categoria, $limit = 20) {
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
                p.categoria,
                p.stock,
                p.status
            FROM productos p
            WHERE p.status = 'activo' 
            AND p.categoria = ?
            ORDER BY p.destacado DESC, p.fecha_creacion DESC
            LIMIT ?
        ");
        
        $stmt->execute([$categoria, $limit]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        error_log("Error obteniendo productos por categoría: " . $e->getMessage());
        return [];
    }
}

// Función para obtener información de la categoría
function getCategoriaInfo($pdo, $categoria) {
    try {
        $stmt = $pdo->prepare("
            SELECT 
                c.id,
                c.nombre,
                c.descripcion,
                c.imagen,
                c.orden
            FROM categorias c
            WHERE c.nombre = ? AND c.activa = 1
        ");
        
        $stmt->execute([$categoria]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Error obteniendo información de categoría: " . $e->getMessage());
        return null;
    }
}

// Obtener categoría de la URL
$categoria = isset($_GET['categoria']) ? trim($_GET['categoria']) : '';

if (empty($categoria)) {
    header('Location: index.php');
    exit;
}

// Conectar a la base de datos
$pdo = connectDatabase();

// Obtener datos
$productos = [];
$categoria_info = null;

if ($pdo) {
    $productos = getProductosPorCategoria($pdo, $categoria, 50);
    $categoria_info = getCategoriaInfo($pdo, $categoria);
    
    if (!$categoria_info) {
        header('Location: index.php');
        exit;
    }
} else {
    error_log("Error: No se pudo conectar a la base de datos en productos-categoria.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($categoria_info['nombre'] ?? $categoria) ?> - Vestitela</title>
    <meta name="description" content="<?= htmlspecialchars($categoria_info['descripcion'] ?? 'Productos de la categoría ' . $categoria) ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome-free/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Evara Icons -->
    <link href="assets/fonts/uicons-regular-straight.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/main.css" rel="stylesheet">
    
    <style>
        .category-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        
        .product-card {
            border: 1px solid #e9ecef;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .product-image {
            height: 200px;
            object-fit: cover;
            width: 100%;
        }
        
        .product-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: #3bb77e;
        }
        
        .breadcrumb {
            background: transparent;
            padding: 0;
        }
        
        .breadcrumb-item a {
            color: #6c757d;
            text-decoration: none;
        }
        
        .breadcrumb-item.active {
            color: #495057;
        }
        
        .category-icon {
            font-size: 3rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 20px;
        }
        
        .filters-section {
            background: #f8f9fa;
            padding: 20px 0;
            margin-bottom: 30px;
        }
        
        .sort-select {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 8px 12px;
        }
    </style>
</head>
<body>
    <?php require_once 'header.php'; ?>

    <!-- Header de Categoría -->
    <section class="category-header">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                            <li class="breadcrumb-item active"><?= htmlspecialchars($categoria_info['nombre'] ?? $categoria) ?></li>
                        </ol>
                    </nav>
                    
                    <div class="category-icon">
                        <i class="fi-rs-shopping-bag"></i>
                    </div>
                    
                    <h1 class="display-4 mb-3"><?= htmlspecialchars($categoria_info['nombre'] ?? $categoria) ?></h1>
                    
                    <?php if (!empty($categoria_info['descripcion'])): ?>
                        <p class="lead opacity-75"><?= htmlspecialchars($categoria_info['descripcion']) ?></p>
                    <?php endif; ?>
                    
                    <p class="mb-0">
                        <span class="badge bg-light text-dark fs-6">
                            <?= count($productos) ?> producto<?= count($productos) != 1 ? 's' : '' ?>
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Filtros y Ordenamiento -->
    <section class="filters-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Filtrar y Ordenar</h5>
                </div>
                <div class="col-md-6 text-md-end">
                    <select class="sort-select" id="sortSelect">
                        <option value="destacados">Destacados primero</option>
                        <option value="precio_asc">Precio: Menor a Mayor</option>
                        <option value="precio_desc">Precio: Mayor a Menor</option>
                        <option value="nuevos">Más recientes</option>
                        <option value="nombre_asc">Nombre: A-Z</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Productos -->
    <section class="products-section mb-5">
        <div class="container">
            <?php if (empty($productos)): ?>
                <!-- Mensaje cuando no hay productos -->
                <div class="row">
                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="fi-rs-box" style="font-size: 4rem; color: #ccc;"></i>
                            <h3 class="mt-3">No hay productos en esta categoría</h3>
                            <p class="text-muted">Por el momento no tenemos productos en <?= htmlspecialchars($categoria_info['nombre'] ?? $categoria) ?>. ¡Vuelve pronto!</p>
                            <a href="index.php" class="btn btn-primary">Ver otras categorías</a>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <!-- Grid de productos -->
                <div class="row" id="productsGrid">
                    <?php foreach ($productos as $producto): ?>
                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                        <div class="product-card">
                            <div class="position-relative">
                                <img src="<?= getProductImageUrl($producto['imagen_principal'] ?? '') ?>" 
                                     alt="<?= htmlspecialchars($producto['nombre']) ?>" 
                                     class="product-image">
                                
                                <?php if ($producto['destacado']): ?>
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-star me-1"></i>Destacado
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($producto['stock'] <= 0): ?>
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-danger">Agotado</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="p-3">
                                <h6 class="product-title mb-2">
                                    <a href="producto-detalle.php?id=<?= $producto['id'] ?>" 
                                       class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($producto['nombre']) ?>
                                    </a>
                                </h6>
                                
                                <div class="product-price mb-2">
                                    $<?= number_format($producto['precio'], 2) ?>
                                </div>
                                
                                <div class="d-grid">
                                    <a href="producto-detalle.php?id=<?= $producto['id'] ?>" 
                                       class="btn btn-outline-primary btn-sm">
                                        Ver Detalle
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php require_once 'footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Funcionalidad de ordenamiento
        document.getElementById('sortSelect').addEventListener('change', function() {
            const sortValue = this.value;
            const productsGrid = document.getElementById('productsGrid');
            const products = Array.from(productsGrid.children);
            
            products.sort((a, b) => {
                const priceA = parseFloat(a.querySelector('.product-price').textContent.replace('$', ''));
                const priceB = parseFloat(b.querySelector('.product-price').textContent.replace('$', ''));
                const titleA = a.querySelector('.product-title').textContent.toLowerCase();
                const titleB = b.querySelector('.product-title').textContent.toLowerCase();
                
                switch(sortValue) {
                    case 'precio_asc':
                        return priceA - priceB;
                    case 'precio_desc':
                        return priceB - priceA;
                    case 'nombre_asc':
                        return titleA.localeCompare(titleB);
                    case 'destacados':
                        // Los destacados ya vienen primero desde la base de datos
                        return 0;
                    default:
                        return 0;
                }
            });
            
            // Limpiar y reinsertar productos ordenados
            productsGrid.innerHTML = '';
            products.forEach(product => productsGrid.appendChild(product));
        });
    </script>
</body>
</html>
