<?php
/**
 * CONFIGURACIÓN DE BASE DE DATOS PARA VESTITELA
 * 
 * Este archivo contiene la configuración de conexión a la base de datos
 * y funciones de utilidad para el manejo de la BD.
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'vestitela_db');
define('DB_USER', 'root'); // Cambiar en producción
define('DB_PASS', ''); // Cambiar en producción
define('DB_PORT', 3306);
define('DB_CHARSET', 'utf8mb4');

// Configuración de timezone
define('DB_TIMEZONE', 'America/Panama');

// Opciones de PDO
define('DB_OPTIONS', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
]);

// DSN de conexión (sin dbname para mayor flexibilidad)
define('DB_DSN', "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";charset=" . DB_CHARSET);

/**
 * Función para conectar a la base de datos
 * 
 * @return PDO|null Retorna la conexión PDO o null si hay error
 */
function connectDatabase() {
    try {
        // Construir DSN con base de datos específica
        $dsn = DB_DSN . ";dbname=" . DB_NAME;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, DB_OPTIONS);
        
        // Intentar establecer timezone de forma segura
        try {
            $pdo->exec("SET time_zone = '" . DB_TIMEZONE . "'");
        } catch (Exception $e) {
            // Si falla el timezone, usar UTC como fallback
            $pdo->exec("SET time_zone = '+00:00'");
            error_log("No se pudo establecer timezone '" . DB_TIMEZONE . "', usando UTC como fallback");
        }
        
        return $pdo;
    } catch (PDOException $e) {
        error_log("Error de conexión a la base de datos: " . $e->getMessage());
        return false;
    }
}

/**
 * Función para verificar la conexión a la base de datos
 * 
 * @return bool True si la conexión es exitosa, false en caso contrario
 */
function testDatabaseConnection() {
    $pdo = connectDatabase();
    if ($pdo) {
        try {
            $stmt = $pdo->query("SELECT 1");
            return $stmt->fetchColumn() == 1;
        } catch (Exception $e) {
            error_log("Error verificando conexión: " . $e->getMessage());
            return false;
        }
    }
    return false;
}

/**
 * Función para obtener estadísticas básicas de la base de datos
 * 
 * @return array Array con estadísticas básicas
 */
function getDatabaseStats() {
    $pdo = connectDatabase();
    if (!$pdo) return [];
    
    try {
        $stats = [];
        
        // Contar usuarios
        $stmt = $pdo->query("SELECT COUNT(*) FROM usuarios");
        $stats['total_usuarios'] = $stmt->fetchColumn();
        
        // Contar productos
        $stmt = $pdo->query("SELECT COUNT(*) FROM productos");
        $stats['total_productos'] = $stmt->fetchColumn();
        
        // Contar categorías
        $stmt = $pdo->query("SELECT COUNT(*) FROM categorias");
        $stats['total_categorias'] = $stmt->fetchColumn();
        
        // Contar visitantes hoy
        $stmt = $pdo->query("SELECT COUNT(DISTINCT session_id) FROM log_seguimiento WHERE DATE(fecha_visita) = CURDATE()");
        $stats['visitantes_hoy'] = $stmt->fetchColumn();
        
        // Contar páginas vistas hoy
        $stmt = $pdo->query("SELECT COUNT(*) FROM log_seguimiento WHERE DATE(fecha_visita) = CURDATE()");
        $stats['paginas_hoy'] = $stmt->fetchColumn();
        
        return $stats;
    } catch (Exception $e) {
        error_log("Error obteniendo estadísticas: " . $e->getMessage());
        return [];
    }
}

/**
 * Función para limpiar datos antiguos de analytics
 * 
 * @param int $daysToKeep Días a mantener (por defecto 365)
 * @return int Número de registros eliminados
 */
function cleanupOldAnalytics($daysToKeep = 365) {
    $pdo = connectDatabase();
    if (!$pdo) return 0;
    
    try {
        $stmt = $pdo->prepare("DELETE FROM log_seguimiento WHERE fecha_visita < DATE_SUB(NOW(), INTERVAL ? DAY)");
        $stmt->execute([$daysToKeep]);
        return $stmt->rowCount();
    } catch (Exception $e) {
        error_log("Error limpiando analytics: " . $e->getMessage());
        return 0;
    }
}

// Verificar conexión al cargar el archivo
if (!defined('SKIP_DB_TEST')) {
    if (!testDatabaseConnection()) {
        error_log("ADVERTENCIA: No se pudo conectar a la base de datos");
    }
}
?>
