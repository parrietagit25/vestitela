<?php
/**
 * OBTENER IMÁGENES DE UN PRODUCTO
 * 
 * Retorna las imágenes asociadas a un producto específico
 */

header('Content-Type: application/json');
require_once '../config/database.php';

// Verificar que sea una petición GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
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

$response = ['success' => false, 'message' => '', 'images' => []];

try {
    $producto_id = $_GET['producto_id'] ?? null;
    
    if (!$producto_id) {
        throw new Exception('ID de producto requerido');
    }

    // Conectar a la base de datos
    $pdo = connectDatabase();
    if (!$pdo) {
        throw new Exception('Error de conexión a la base de datos');
    }

    // Obtener imágenes del producto
    $stmt = $pdo->prepare("SELECT * FROM imagenes_productos WHERE producto_id = ? ORDER BY orden ASC, fecha_creacion ASC");
    $stmt->execute([$producto_id]);
    $imagenes = $stmt->fetchAll();

    $response = [
        'success' => true,
        'message' => 'Imágenes obtenidas exitosamente',
        'images' => $imagenes
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
    http_response_code(400);
}

echo json_encode($response);
?>
