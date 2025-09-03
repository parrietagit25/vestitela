<?php
/**
 * PRUEBA DE DETALLE DE PRODUCTO
 * 
 * Este archivo verifica que el detalle del producto funcione correctamente
 */

require_once 'config/database.php';

echo "<h2>🧪 PRUEBA DE DETALLE DE PRODUCTO</h2>";

// PASO 1: Verificar conexión
echo "<h3>📡 PASO 1: VERIFICAR CONEXIÓN</h3>";
$pdo = connectDatabase();
if ($pdo) {
    echo "✅ Conexión exitosa<br>";
} else {
    echo "❌ Error de conexión<br>";
    exit;
}

// PASO 2: Verificar productos disponibles
echo "<h3>📦 PASO 2: VERIFICAR PRODUCTOS DISPONIBLES</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE status = 'activo'");
    $total = $stmt->fetch();
    echo "✅ Productos activos: {$total['total']}<br>";
    
    if ($total['total'] > 0) {
        $stmt = $pdo->query("SELECT id, nombre, precio, categoria FROM productos WHERE status = 'activo' ORDER BY id ASC LIMIT 3");
        $productos = $stmt->fetchAll();
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Categoría</th><th>Enlace</th></tr>";
        foreach ($productos as $prod) {
            echo "<tr>";
            echo "<td>{$prod['id']}</td>";
            echo "<td>{$prod['nombre']}</td>";
            echo "<td>\${$prod['precio']}</td>";
            echo "<td>{$prod['categoria']}</td>";
            echo "<td><a href='producto-detalle.php?id={$prod['id']}' target='_blank'>Ver Detalle</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error verificando productos: " . $e->getMessage() . "<br>";
}

// PASO 3: Verificar imágenes de productos
echo "<h3>🖼️ PASO 3: VERIFICAR IMÁGENES DE PRODUCTOS</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM imagenes_productos");
    $total = $stmt->fetch();
    echo "📸 Total de imágenes: {$total['total']}<br>";
    
    if ($total['total'] > 0) {
        $stmt = $pdo->query("SELECT * FROM imagenes_productos ORDER BY producto_id ASC LIMIT 5");
        $imagenes = $stmt->fetchAll();
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Producto ID</th><th>URL</th><th>Tipo</th><th>Orden</th></tr>";
        foreach ($imagenes as $img) {
            echo "<tr>";
            echo "<td>{$img['id']}</td>";
            echo "<td>{$img['producto_id']}</td>";
            echo "<td>{$img['imagen_url']}</td>";
            echo "<td>{$img['tipo']}</td>";
            echo "<td>{$img['orden']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error verificando imágenes: " . $e->getMessage() . "<br>";
}

// PASO 4: Probar consulta de producto específico
echo "<h3>🔍 PASO 4: PROBAR CONSULTA DE PRODUCTO ESPECÍFICO</h3>";
try {
    $productoId = 1; // Probar con el primer producto
    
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
    
    if ($producto) {
        echo "✅ Producto encontrado:<br>";
        echo "- ID: {$producto['id']}<br>";
        echo "- Nombre: {$producto['nombre']}<br>";
        echo "- Precio: \${$producto['precio']}<br>";
        echo "- Categoría: {$producto['categoria']}<br>";
        echo "- Status: {$producto['status']}<br>";
        echo "- Imagen Principal: " . ($producto['imagen_principal'] ?: 'Sin imagen') . "<br>";
    } else {
        echo "❌ Producto no encontrado o inactivo<br>";
    }
} catch (Exception $e) {
    echo "❌ Error consultando producto: " . $e->getMessage() . "<br>";
}

// PASO 5: Probar consulta de imágenes del producto
echo "<h3>🖼️ PASO 5: PROBAR CONSULTA DE IMÁGENES DEL PRODUCTO</h3>";
try {
    $productoId = 1; // Probar con el primer producto
    
    $stmt = $pdo->prepare("
        SELECT * FROM imagenes_productos 
        WHERE producto_id = ? 
        ORDER BY orden ASC, fecha_creacion ASC
    ");
    $stmt->execute([$productoId]);
    $imagenes = $stmt->fetchAll();
    
    echo "📸 Imágenes encontradas para producto {$productoId}: " . count($imagenes) . "<br>";
    
    if (!empty($imagenes)) {
        foreach ($imagenes as $img) {
            echo "- Imagen: {$img['imagen_url']} (Tipo: {$img['tipo']}, Orden: {$img['orden']})<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Error consultando imágenes: " . $e->getMessage() . "<br>";
}

// PASO 6: Probar consulta de productos relacionados
echo "<h3>🔗 PASO 6: PROBAR CONSULTA DE PRODUCTOS RELACIONADOS</h3>";
try {
    $productoId = 1; // Probar con el primer producto
    $categoria = 'Belleza'; // Categoría de ejemplo
    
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
    $stmt->execute([$categoria, $productoId]);
    $productosRelacionados = $stmt->fetchAll();
    
    echo "🔗 Productos relacionados en categoría '{$categoria}': " . count($productosRelacionados) . "<br>";
    
    if (!empty($productosRelacionados)) {
        foreach ($productosRelacionados as $rel) {
            echo "- {$rel['nombre']} (\${$rel['precio']})<br>";
        }
    }
} catch (Exception $e) {
    echo "❌ Error consultando productos relacionados: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>🎯 PRÓXIMOS PASOS:</h3>";
echo "1. Revisa la información de arriba<br>";
echo "2. Si todo está correcto, prueba los enlaces de detalle<br>";
echo "3. Verifica que se muestren las imágenes y datos correctamente<br>";
echo "4. Una vez que funcione, elimina este archivo de prueba<br>";
?>
