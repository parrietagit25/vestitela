<?php
/**
 * PRUEBA DE CATEGORÍAS - VESTITELA
 * 
 * Este archivo verifica que las categorías estén funcionando correctamente
 */

require_once 'config/database.php';
echo "<h2>🧪 PRUEBA DE CATEGORÍAS</h2>";

// PASO 1: Verificar conexión
echo "<h3>📡 PASO 1: VERIFICAR CONEXIÓN</h3>";
$pdo = connectDatabase();
if ($pdo) {
    echo "✅ Conexión exitosa<br>";
} else {
    echo "❌ Error de conexión<br>";
    exit;
}

// PASO 2: Verificar tabla de categorías
echo "<h3>🏷️ PASO 2: VERIFICAR TABLA DE CATEGORÍAS</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM categorias");
    $total = $stmt->fetch();
    echo "📊 Total de categorías: {$total['total']}<br>";
    
    if ($total['total'] > 0) {
        $stmt = $pdo->query("SELECT * FROM categorias WHERE activa = 1 ORDER BY orden ASC, nombre ASC LIMIT 10");
        $categorias = $stmt->fetchAll();
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Orden</th><th>Activa</th></tr>";
        foreach ($categorias as $cat) {
            echo "<tr>";
            echo "<td>{$cat['id']}</td>";
            echo "<td>{$cat['nombre']}</td>";
            echo "<td>" . ($cat['descripcion'] ?: 'Sin descripción') . "</td>";
            echo "<td>{$cat['orden']}</td>";
            echo "<td>" . ($cat['activa'] ? 'Sí' : 'No') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error verificando categorías: " . $e->getMessage() . "<br>";
}

// PASO 3: Verificar productos por categoría
echo "<h3>📦 PASO 3: VERIFICAR PRODUCTOS POR CATEGORÍA</h3>";
try {
    $stmt = $pdo->query("SELECT c.nombre as categoria, COUNT(p.id) as total_productos 
                         FROM categorias c 
                         LEFT JOIN productos p ON c.nombre = p.categoria 
                         WHERE c.activa = 1 
                         GROUP BY c.nombre 
                         ORDER BY c.orden ASC");
    $stats = $stmt->fetchAll();
    
    if (!empty($stats)) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>Categoría</th><th>Total Productos</th><th>Enlace de Prueba</th></tr>";
        foreach ($stats as $stat) {
            $enlace = "productos-categoria.php?categoria=" . urlencode($stat['categoria']);
            echo "<tr>";
            echo "<td>{$stat['categoria']}</td>";
            echo "<td>{$stat['total_productos']}</td>";
            echo "<td><a href='{$enlace}' target='_blank'>Ver productos</a></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error verificando productos por categoría: " . $e->getMessage() . "<br>";
}

// PASO 4: Verificar archivos creados
echo "<h3>📄 PASO 4: VERIFICAR ARCHIVOS CREADOS</h3>";
$archivos = [
    'productos-categoria.php' => 'Página de productos por categoría',
    'index.php' => 'Página principal con categorías'
];

foreach ($archivos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "✅ {$archivo} - {$descripcion}<br>";
    } else {
        echo "❌ {$archivo} - {$descripcion} NO existe<br>";
    }
}

echo "<hr>";
echo "<h3>🎯 PRÓXIMOS PASOS:</h3>";
echo "1. Ve a: <a href='index.php'>index.php</a> para ver las categorías más pequeñas y centradas<br>";
echo "2. Haz clic en cualquier categoría para ir a: productos-categoria.php<br>";
echo "3. Verifica que las categorías sean más pequeñas y estén centradas<br>";
echo "4. Verifica que al hacer clic te lleven a los productos de esa categoría<br>";

echo "<hr>";
echo "<h3>🔗 ENLACES DE PRUEBA:</h3>";
echo "<ul>";
echo "<li><a href='index.php'>Página Principal</a> - Ver categorías más pequeñas</li>";
echo "<li><a href='productos-categoria.php?categoria=test'>Productos por Categoría (test)</a> - Probar la página</li>";
echo "</ul>";
?>
