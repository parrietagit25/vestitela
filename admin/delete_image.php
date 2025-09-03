<?php
/**
 * MANEJADOR DE ELIMINACIÓN DE IMÁGENES
 * 
 * Elimina imágenes de productos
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
if (!isset($_SESSION['admin_usuario_id']) || empty($_SESSION['admin_usuario_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autenticado']);
    exit;
}

$response = ['success' => false, 'message' => ''];

try {
    $imagen_id = $_POST['imagen_id'] ?? null;
    
    if (!$imagen_id) {
        throw new Exception('ID de imagen requerido');
    }

    // Conectar a la base de datos
    $pdo = connectDatabase();
    if (!$pdo) {
        throw new Exception('Error de conexión a la base de datos');
    }

    // Obtener información de la imagen antes de eliminar
    $stmt = $pdo->prepare("SELECT * FROM imagenes_productos WHERE id = ?");
    $stmt->execute([$imagen_id]);
    $imagen = $stmt->fetch();

    if (!$imagen) {
        throw new Exception('Imagen no encontrada');
    }

    // Eliminar archivo físico
    $file_path = '../' . $imagen['imagen_url'];
    if (file_exists($file_path)) {
        unlink($file_path);
    }

    // Si era imagen principal, limpiar el campo en productos
    if ($imagen['tipo'] === 'principal') {
        $stmt = $pdo->prepare("UPDATE productos SET imagen_principal = NULL WHERE id = ?");
        $stmt->execute([$imagen['producto_id']]);
    }

    // Eliminar registro de la base de datos
    $stmt = $pdo->prepare("DELETE FROM imagenes_productos WHERE id = ?");
    $stmt->execute([$imagen_id]);

    $response = [
        'success' => true,
        'message' => 'Imagen eliminada exitosamente'
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    http_response_code(400);
}

echo json_encode($response);
?>
