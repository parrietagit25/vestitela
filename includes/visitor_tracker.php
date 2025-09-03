<?php
/**
 * VISITOR TRACKER PARA VESTITELA
 * 
 * Este archivo implementa el tracking automático de visitantes
 * para capturar datos de analytics y comportamiento de usuarios.
 * 
 * USO: Incluir este archivo al inicio de cada página
 * require_once 'includes/visitor_tracker.php';
 * 
 * El tracking se ejecuta automáticamente al incluir el archivo
 */

// Evitar tracking en bots y crawlers
function isBot($userAgent) {
    $bots = [
        'bot', 'crawler', 'spider', 'scraper', 'crawling',
        'googlebot', 'bingbot', 'facebookexternalhit', 'twitterbot',
        'linkedinbot', 'whatsapp', 'telegrambot', 'slackbot'
    ];
    
    $userAgent = strtolower($userAgent);
    foreach ($bots as $bot) {
        if (strpos($userAgent, $bot) !== false) {
            return true;
        }
    }
    
    return false;
}

// Detectar tipo de dispositivo
function detectDeviceType($userAgent) {
    $userAgent = strtolower($userAgent);
    
    if (strpos($userAgent, 'mobile') !== false || 
        strpos($userAgent, 'android') !== false || 
        strpos($userAgent, 'iphone') !== false || 
        strpos($userAgent, 'ipad') !== false) {
        return 'mobile';
    } elseif (strpos($userAgent, 'tablet') !== false || 
              strpos($userAgent, 'ipad') !== false) {
        return 'tablet';
    } else {
        return 'desktop';
    }
}

// Detectar navegador
function detectBrowser($userAgent) {
    $userAgent = strtolower($userAgent);
    
    if (strpos($userAgent, 'chrome') !== false) {
        return 'Chrome';
    } elseif (strpos($userAgent, 'firefox') !== false) {
        return 'Firefox';
    } elseif (strpos($userAgent, 'safari') !== false) {
        return 'Safari';
    } elseif (strpos($userAgent, 'edge') !== false) {
        return 'Edge';
    } elseif (strpos($userAgent, 'opera') !== false) {
        return 'Opera';
    } else {
        return 'Otro';
    }
}

// Detectar sistema operativo
function detectOS($userAgent) {
    $userAgent = strtolower($userAgent);
    
    if (strpos($userAgent, 'windows') !== false) {
        return 'Windows';
    } elseif (strpos($userAgent, 'mac') !== false) {
        return 'macOS';
    } elseif (strpos($userAgent, 'linux') !== false) {
        return 'Linux';
    } elseif (strpos($userAgent, 'android') !== false) {
        return 'Android';
    } elseif (strpos($userAgent, 'ios') !== false) {
        return 'iOS';
    } else {
        return 'Otro';
    }
}

// Obtener IP del visitante
function getVisitorIP() {
    $ipKeys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    
    foreach ($ipKeys as $key) {
        if (array_key_exists($key, $_SERVER) === true) {
            foreach (explode(',', $_SERVER[$key]) as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP, 
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
                    return $ip;
                }
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

// Obtener geolocalización básica (requiere servicio externo)
function getGeolocation($ip) {
    // Para implementación completa, usar servicios como:
    // - ipapi.co (gratuito, 1000 requests/día)
    // - ipinfo.io (gratuito, 50,000 requests/mes)
    // - maxmind.com (GeoIP2)
    
    // Por ahora, retornar valores por defecto
    return [
        'pais' => 'Panamá',
        'ciudad' => 'Ciudad de Panamá',
        'region' => 'Panamá',
        'timezone' => 'America/Panama'
    ];
}

// Registrar visita en la base de datos
function registerVisit($pdo, $sessionId, $pageName) {
    try {
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        $ipAddress = getVisitorIP();
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $fullUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . 
                   "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        
        // Detectar información del dispositivo
        $deviceType = detectDeviceType($userAgent);
        $browser = detectBrowser($userAgent);
        $os = detectOS($userAgent);
        
        // Obtener geolocalización
        $geo = getGeolocation($ipAddress);
        
        // Obtener resolución de pantalla (requiere JavaScript)
        $screenResolution = $_COOKIE['screen_resolution'] ?? '1920x1080';
        $language = $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? 'es';
        $language = substr($language, 0, 2); // Solo los primeros 2 caracteres
        
        // Verificar cookies y JavaScript
        $cookiesEnabled = isset($_COOKIE['tracking_enabled']) ? true : false;
        $javascriptEnabled = isset($_COOKIE['js_enabled']) ? true : false;
        
        // Preparar datos adicionales
        $additionalData = json_encode([
            'user_agent' => $userAgent,
            'accept_language' => $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '',
            'accept_encoding' => $_SERVER['HTTP_ACCEPT_ENCODING'] ?? '',
            'connection' => $_SERVER['HTTP_CONNECTION'] ?? '',
            'host' => $_SERVER['HTTP_HOST'] ?? '',
            'query_string' => $_SERVER['QUERY_STRING'] ?? ''
        ]);
        
        // Usar el procedimiento almacenado para registrar la visita
        $stmt = $pdo->prepare("CALL sp_registrar_visita(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $sessionId,
            $ipAddress,
            $userAgent,
            $pageName,
            $fullUrl,
            $referer,
            $deviceType,
            $browser,
            $os,
            $screenResolution,
            $language
        ]);
        
        return true;
    } catch (Exception $e) {
        // Log del error pero no interrumpir la funcionalidad
        error_log("Error registrando visita: " . $e->getMessage());
        return false;
    }
}

// Función principal de tracking
function trackVisitor($pdo, $pageName = null) {
    // Evitar tracking en bots
    $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
    if (isBot($userAgent)) {
        return false;
    }
    
    // Obtener o crear session ID
    if (!isset($_COOKIE['vestitela_session'])) {
        $sessionId = 'sess_' . uniqid() . '_' . time();
        setcookie('vestitela_session', $sessionId, time() + (86400 * 30), '/'); // 30 días
    } else {
        $sessionId = $_COOKIE['vestitela_session'];
    }
    
    // Si no se especifica página, usar el script actual
    if ($pageName === null) {
        $pageName = basename($_SERVER['SCRIPT_NAME']);
    }
    
    // Registrar la visita
    return registerVisit($pdo, $sessionId, $pageName);
}

// Función para obtener estadísticas básicas
function getBasicStats($pdo) {
    try {
        $stats = [];
        
        // Total de visitantes únicos hoy
        $stmt = $pdo->query("SELECT COUNT(DISTINCT session_id) as visitantes_hoy FROM log_seguimiento WHERE DATE(fecha_visita) = CURDATE()");
        $stats['visitantes_hoy'] = $stmt->fetchColumn();
        
        // Total de páginas vistas hoy
        $stmt = $pdo->query("SELECT COUNT(*) as paginas_hoy FROM log_seguimiento WHERE DATE(fecha_visita) = CURDATE()");
        $stats['paginas_hoy'] = $stmt->fetchColumn();
        
        // Dispositivos más usados hoy
        $stmt = $pdo->query("SELECT dispositivo_tipo, COUNT(*) as total FROM log_seguimiento WHERE DATE(fecha_visita) = CURDATE() GROUP BY dispositivo_tipo ORDER BY total DESC");
        $stats['dispositivos'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Páginas más visitadas hoy
        $stmt = $pdo->query("SELECT pagina_visitada, COUNT(*) as total FROM log_seguimiento WHERE DATE(fecha_visita) = CURDATE() GROUP BY pagina_visitada ORDER BY total DESC LIMIT 5");
        $stats['paginas_populares'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return $stats;
    } catch (Exception $e) {
        error_log("Error obteniendo estadísticas: " . $e->getMessage());
        return [];
    }
}

// Función para limpiar datos antiguos
function cleanupOldData($pdo, $daysToKeep = 365) {
    try {
        $stmt = $pdo->prepare("DELETE FROM log_seguimiento WHERE fecha_visita < DATE_SUB(NOW(), INTERVAL ? DAY)");
        $stmt->execute([$daysToKeep]);
        
        $deletedRows = $stmt->rowCount();
        return $deletedRows;
    } catch (Exception $e) {
        error_log("Error limpiando datos antiguos: " . $e->getMessage());
        return 0;
    }
}

// Función para generar reporte de analytics
function generateAnalyticsReport($pdo, $startDate, $endDate) {
    try {
        $stmt = $pdo->prepare("CALL sp_obtener_stats_visitantes(?, ?)");
        $stmt->execute([$startDate, $endDate]);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        error_log("Error generando reporte: " . $e->getMessage());
        return [];
    }
}

// Configuración automática de cookies para tracking
function setupTrackingCookies() {
    // Cookie para resolución de pantalla (se establece via JavaScript)
    if (!isset($_COOKIE['screen_resolution'])) {
        echo "<script>
            document.cookie = 'screen_resolution=' + screen.width + 'x' + screen.height + '; path=/; max-age=31536000';
        </script>";
    }
    
    // Cookie para verificar JavaScript
    if (!isset($_COOKIE['js_enabled'])) {
        echo "<script>
            document.cookie = 'js_enabled=true; path=/; max-age=31536000';
        </script>";
    }
    
    // Cookie para tracking habilitado
    if (!isset($_COOKIE['tracking_enabled'])) {
        setcookie('tracking_enabled', 'true', time() + (86400 * 30), '/');
    }
}

// Función para mostrar banner de cookies (GDPR compliance)
function showCookieBanner() {
    if (!isset($_COOKIE['cookies_accepted'])) {
        echo '<div id="cookie-banner" style="position: fixed; bottom: 0; left: 0; right: 0; background: #333; color: white; padding: 15px; text-align: center; z-index: 9999;">
            <p>Este sitio web utiliza cookies para mejorar tu experiencia y analizar el tráfico. 
            <button onclick="acceptCookies()" style="background: #4CAF50; color: white; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer;">Aceptar</button>
            <button onclick="rejectCookies()" style="background: #f44336; color: white; border: none; padding: 10px 20px; margin-left: 10px; cursor: pointer;">Rechazar</button>
            </p>
        </div>
        <script>
        function acceptCookies() {
            document.cookie = "cookies_accepted=true; path=/; max-age=31536000";
            document.getElementById("cookie-banner").style.display = "none";
        }
        function rejectCookies() {
            document.cookie = "cookies_accepted=false; path=/; max-age=31536000";
            document.getElementById("cookie-banner").style.display = "none";
        }
        </script>';
    }
}

// Ejecutar tracking automáticamente si se incluye este archivo
if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
    // En producción, solo registrar si las cookies están aceptadas
    if (isset($_COOKIE['cookies_accepted']) && $_COOKIE['cookies_accepted'] === 'true') {
        // Aquí se ejecutaría el tracking si se tiene acceso a la base de datos
        // trackVisitor($pdo, basename($_SERVER['SCRIPT_NAME']));
    }
} else {
    // En desarrollo, mostrar banner y configurar cookies
    showCookieBanner();
    setupTrackingCookies();
}

/**
 * INSTRUCCIONES DE USO:
 * 
 * 1. Incluir este archivo al inicio de cada página:
 *    require_once 'includes/visitor_tracker.php';
 * 
 * 2. Para tracking manual:
 *    trackVisitor($pdo, 'nombre_pagina');
 * 
 * 3. Para obtener estadísticas:
 *    $stats = getBasicStats($pdo);
 * 
 * 4. Para generar reportes:
 *    $report = generateAnalyticsReport($pdo, '2024-01-01', '2024-12-31');
 * 
 * 5. Para limpiar datos antiguos:
 *    $deleted = cleanupOldData($pdo, 365); // Mantener 1 año
 * 
 * NOTAS IMPORTANTES:
 * - Respetar la privacidad del usuario
 * - Cumplir con GDPR/leyes de privacidad
 * - No rastrear información personal sensible
 * - Permitir al usuario opt-out del tracking
 */
?>
