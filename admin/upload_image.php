<?php
/**
 * MANEJADOR DE SUBIDA DE IMÁGENES
 * 
 * Procesa la subida de imágenes para productos
 */

header('Content-Type: application/json');
require_once '../config/database.php';

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido']);
    exit;
}

// Verificar autenticación
session_start();

// Debug: Log de sesión para troubleshooting
error_log("DEBUG: Session data: " . print_r($_SESSION, true));
error_log("DEBUG: admin_usuario_id: " . ($_SESSION['admin_usuario_id'] ?? 'NO SET'));

if (!isset($_SESSION['admin_usuario_id']) || empty($_SESSION['admin_usuario_id'])) {
    error_log("DEBUG: Authentication failed - Session data: " . print_r($_SESSION, true));
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado', 'debug' => 'Session data: ' . print_r($_SESSION, true)]);
    exit;
}

$response = ['success' => false, 'message' => '', 'data' => null];

try {
    // Verificar que se haya enviado un archivo
    if (!isset($_FILES['imagen']) || $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error en la subida del archivo');
    }

    $file = $_FILES['imagen'];
    $producto_id = $_POST['producto_id'] ?? null;
    $tipo = $_POST['tipo'] ?? 'secundaria';
    $orden = (int)($_POST['orden'] ?? 0);

    // Validar tipo de archivo
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowed_types)) {
        throw new Exception('Tipo de archivo no permitido. Solo se permiten: JPG, PNG, GIF, WEBP');
    }

    // Validar tamaño (máximo 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('El archivo es demasiado grande. Máximo 5MB');
    }

    // Generar nombre único para el archivo
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $upload_path = '../uploads/productos/' . $filename;

    // Crear directorio si no existe
    if (!is_dir('../uploads/productos/')) {
        mkdir('../uploads/productos/', 0755, true);
    }

    // Mover archivo subido
    if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
        throw new Exception('Error al guardar el archivo');
    }

    // Conectar a la base de datos
    $pdo = connectDatabase();
    if (!$pdo) {
        throw new Exception('Error de conexión a la base de datos');
    }

    // Si es imagen principal, actualizar el producto
    if ($tipo === 'principal' && $producto_id) {
        $stmt = $pdo->prepare("UPDATE productos SET imagen_principal = ? WHERE id = ?");
        $stmt->execute(['uploads/productos/' . $filename, $producto_id]);
    }

    // Guardar en la tabla de imágenes
    $stmt = $pdo->prepare("INSERT INTO imagenes_productos (producto_id, imagen_url, orden, tipo, fecha_creacion) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$producto_id, 'uploads/productos/' . $filename, $orden, $tipo]);

    $imagen_id = $pdo->lastInsertId();

    $response = [
        'success' => true,
        'message' => 'Imagen subida exitosamente',
        'data' => [
            'id' => $imagen_id,
            'url' => 'uploads/productos/' . $filename,
            'filename' => $filename,
            'tipo' => $tipo,
            'orden' => $orden
        ]
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    http_response_code(400);
}

echo json_encode($response);
?>
