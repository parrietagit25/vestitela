<?php
/**
 * PRUEBA DE FUNCIONALIDAD DE IMÁGENES
 * 
 * Este archivo verifica que todos los componentes de imágenes estén funcionando
 */

require_once '../config/database.php';
echo "<h2>🧪 PRUEBA DE FUNCIONALIDAD DE IMÁGENES</h2>";

// PASO 1: Verificar conexión
echo "<h3>📡 PASO 1: VERIFICAR CONEXIÓN</h3>";
$pdo = connectDatabase();
if ($pdo) {
    echo "✅ Conexión exitosa<br>";
} else {
    echo "❌ Error de conexión<br>";
    exit;
}

// PASO 2: Verificar directorio de uploads
echo "<h3>📁 PASO 2: VERIFICAR DIRECTORIO DE UPLOADS</h3>";
$upload_dir = '../uploads/productos/';
if (is_dir($upload_dir)) {
    echo "✅ Directorio de uploads existe: {$upload_dir}<br>";
    
    if (is_writable($upload_dir)) {
        echo "✅ Directorio es escribible<br>";
    } else {
        echo "❌ Directorio NO es escribible<br>";
    }
} else {
    echo "❌ Directorio de uploads NO existe: {$upload_dir}<br>";
    echo "Creando directorio...<br>";
    if (mkdir($upload_dir, 0755, true)) {
        echo "✅ Directorio creado exitosamente<br>";
    } else {
        echo "❌ Error creando directorio<br>";
    }
}

// PASO 3: Verificar archivos de manejo de imágenes
echo "<h3>📄 PASO 3: VERIFICAR ARCHIVOS DE MANEJO</h3>";
$archivos = [
    'upload_image.php' => 'Subida de imágenes',
    'delete_image.php' => 'Eliminación de imágenes',
    'get_images.php' => 'Obtención de imágenes'
];

foreach ($archivos as $archivo => $descripcion) {
    if (file_exists($archivo)) {
        echo "✅ {$archivo} - {$descripcion}<br>";
    } else {
        echo "❌ {$archivo} - {$descripcion} NO existe<br>";
    }
}

// PASO 4: Verificar tabla de imágenes
echo "<h3>🗄️ PASO 4: VERIFICAR TABLA DE IMÁGENES</h3>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM imagenes_productos");
    $total = $stmt->fetch();
    echo "📸 Total de imágenes en la base de datos: {$total['total']}<br>";
    
    if ($total['total'] > 0) {
        $stmt = $pdo->query("SELECT * FROM imagenes_productos ORDER BY fecha_creacion DESC LIMIT 3");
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
    echo "❌ Error verificando tabla de imágenes: " . $e->getMessage() . "<br>";
}

// PASO 5: Verificar productos con imágenes
echo "<h3>📦 PASO 5: VERIFICAR PRODUCTOS CON IMÁGENES</h3>";
try {
    $stmt = $pdo->query("SELECT p.id, p.nombre, p.imagen_principal, COUNT(i.id) as total_imagenes 
                         FROM productos p 
                         LEFT JOIN imagenes_productos i ON p.id = i.producto_id 
                         GROUP BY p.id 
                         ORDER BY p.id DESC 
                         LIMIT 5");
    $productos = $stmt->fetchAll();
    
    if (!empty($productos)) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Imagen Principal</th><th>Total Imágenes</th></tr>";
        foreach ($productos as $prod) {
            echo "<tr>";
            echo "<td>{$prod['id']}</td>";
            echo "<td>{$prod['nombre']}</td>";
            echo "<td>" . ($prod['imagen_principal'] ?: 'Sin imagen') . "</td>";
            echo "<td>{$prod['total_imagenes']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error verificando productos: " . $e->getMessage() . "<br>";
}

echo "<hr>";
echo "<h3>🎯 PRÓXIMOS PASOS:</h3>";
echo "1. Revisa la información de arriba<br>";
echo "2. Si todo está correcto, ve a: <a href='productos.php'>admin/productos.php</a><br>";
echo "3. Prueba crear/editar un producto y usar el botón 'Gestionar Galería'<br>";
echo "4. Una vez que funcione, elimina este archivo de prueba<br>";
?>
