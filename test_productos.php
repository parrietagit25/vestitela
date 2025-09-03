<?php
/**
 * PRUEBA DE PRODUCTOS EN INDEX
 * 
 * Este archivo verifica que los productos se estén obteniendo correctamente
 */

require_once 'config/database.php';

echo "<h2>🧪 PRUEBA DE PRODUCTOS EN INDEX</h2>";

// PASO 1: Verificar conexión
echo "<h3>📡 PASO 1: VERIFICAR CONEXIÓN</h3>";
$pdo = connectDatabase();
if ($pdo) {
    echo "✅ Conexión exitosa<br>";
} else {
    echo "❌ Error de conexión<br>";
    exit;
}

// PASO 2: Verificar tabla productos
echo "<h3>📦 PASO 2: VERIFICAR TABLA PRODUCTOS</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
    $total = $stmt->fetch();
    echo "📦 Total de productos en la base de datos: {$total['total']}<br>";
    
    if ($total['total'] > 0) {
        $stmt = $pdo->query("SELECT * FROM productos ORDER BY fecha_creacion DESC LIMIT 5");
        $productos = $stmt->fetchAll();
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Status</th><th>Destacado</th><th>Imagen</th></tr>";
        foreach ($productos as $prod) {
            echo "<tr>";
            echo "<td>{$prod['id']}</td>";
            echo "<td>{$prod['nombre']}</td>";
            echo "<td>\${$prod['precio']}</td>";
            echo "<td>{$prod['status']}</td>";
            echo "<td>" . ($prod['destacado'] ? 'Sí' : 'No') . "</td>";
            echo "<td>" . ($prod['imagen_principal'] ?: 'Sin imagen') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error verificando productos: " . $e->getMessage() . "<br>";
}

// PASO 3: Verificar productos activos
echo "<h3>✅ PASO 3: VERIFICAR PRODUCTOS ACTIVOS</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE status = 'activo'");
    $total = $stmt->fetch();
    echo "✅ Productos activos: {$total['total']}<br>";
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE destacado = 1");
    $total = $stmt->fetch();
    echo "⭐ Productos destacados: {$total['total']}<br>";
} catch (Exception $e) {
    echo "❌ Error verificando productos activos: " . $e->getMessage() . "<br>";
}

// PASO 4: Verificar tabla categorias
echo "<h3>🏷️ PASO 4: VERIFICAR TABLA CATEGORIAS</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM categorias");
    $total = $stmt->fetch();
    echo "🏷️ Total de categorías: {$total['total']}<br>";
    
    if ($total['total'] > 0) {
        $stmt = $pdo->query("SELECT * FROM categorias WHERE activa = 1 ORDER BY orden ASC");
        $categorias = $stmt->fetchAll();
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Orden</th><th>Activa</th></tr>";
        foreach ($categorias as $cat) {
            echo "<tr>";
            echo "<td>{$cat['id']}</td>";
            echo "<td>{$cat['nombre']}</td>";
            echo "<td>{$cat['descripcion']}</td>";
            echo "<td>{$cat['orden']}</td>";
            echo "<td>" . ($cat['activa'] ? 'Sí' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error verificando categorías: " . $e->getMessage() . "<br>";
}

// PASO 5: Probar función getProductosDestacados
echo "<h3>🔍 PASO 5: PROBAR FUNCIÓN GETPRODUCTOSDESTACADOS</h3>";
try {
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
    
    $productos_test = getProductosDestacados($pdo, 5);
    echo "📦 Productos obtenidos por la función: " . count($productos_test) . "<br>";
    
    if (!empty($productos_test)) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Precio</th><th>Categoría</th><th>Destacado</th></tr>";
        foreach ($productos_test as $prod) {
            echo "<tr>";
            echo "<td>{$prod['id']}</td>";
            echo "<td>{$prod['nombre']}</td>";
            echo "<td>\${$prod['precio']}</td>";
            echo "<td>{$prod['categoria']}</td>";
            echo "<td>" . ($prod['destacado'] ? 'Sí' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error probando función: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>🎯 PRÓXIMOS PASOS:</h3>";
echo "1. Revisa la información de arriba<br>";
echo "2. Si todo está correcto, ve a: <a href='index.php'>index.php</a><br>";
echo "3. Verifica que se muestren los productos<br>";
echo "4. Una vez que funcione, elimina este archivo de prueba<br>";
?>
