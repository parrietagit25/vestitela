<?php
/**
 * SISTEMA DE AUTENTICACIÓN PARA ADMINISTRACIÓN
 * 
 * Este archivo maneja el login, logout y verificación de sesiones
 * para la zona administrativa de Vestitela.
 */

session_start();

// Incluir configuración de base de datos
require_once '../config/database.php';

/**
 * Función para verificar credenciales de usuario
 * 
 * @param string $usuario Nombre de usuario
 * @param string $clave Contraseña
 * @return array|false Array con datos del usuario o false si falla
 */
function verificarUsuario($usuario, $clave) {
    $pdo = connectDatabase();
    if (!$pdo) return false;
    
    try {
        $stmt = $pdo->prepare("SELECT id, usuario, nombre, stat FROM usuarios WHERE usuario = ? AND clave = ? AND stat = 'activo'");
        $stmt->execute([$usuario, $clave]);
        
        $usuario_data = $stmt->fetch();
        if ($usuario_data) {
            // Registrar login exitoso
            registrarLogin($pdo, $usuario_data['id'], true);
            return $usuario_data;
        }
        
        // Registrar login fallido
        registrarLogin($pdo, null, false, $usuario);
        return false;
    } catch (Exception $e) {
        error_log("Error verificando usuario: " . $e->getMessage());
        return false;
    }
}

/**
 * Función para registrar intentos de login
 * 
 * @param PDO $pdo Conexión a la base de datos
 * @param int|null $usuario_id ID del usuario (null si falla)
 * @param bool $exitoso Si el login fue exitoso
 * @param string $usuario_nombre Nombre de usuario intentado
 */
function registrarLogin($pdo, $usuario_id, $exitoso, $usuario_nombre = '') {
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
        
        $stmt = $pdo->prepare("INSERT INTO log_seguimiento (session_id, ip_address, user_agent, pagina_visitada, datos_adicionales) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            'admin_login_' . uniqid(),
            $ip,
            $user_agent,
            'admin_login',
            json_encode([
                'accion' => $exitoso ? 'LOGIN_EXITOSO' : 'LOGIN_FALLIDO',
                'usuario_id' => $usuario_id,
                'usuario_intentado' => $usuario_nombre,
                'fecha' => date('Y-m-d H:i:s')
            ])
        ]);
    } catch (Exception $e) {
        error_log("Error registrando login: " . $e->getMessage());
    }
}

/**
 * Función para verificar si el usuario está autenticado
 * 
 * @return bool True si está autenticado, false en caso contrario
 */
function estaAutenticado() {
    return isset($_SESSION['admin_usuario_id']) && !empty($_SESSION['admin_usuario_id']);
}

/**
 * Función para obtener datos del usuario autenticado
 * 
 * @return array|null Array con datos del usuario o null si no está autenticado
 */
function obtenerUsuarioAutenticado() {
    if (!estaAutenticado()) return null;
    
    $pdo = connectDatabase();
    if (!$pdo) return null;
    
    try {
        $stmt = $pdo->prepare("SELECT id, usuario, nombre, stat FROM usuarios WHERE id = ? AND stat = 'activo'");
        $stmt->execute([$_SESSION['admin_usuario_id']]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Error obteniendo usuario autenticado: " . $e->getMessage());
        return null;
    }
}

/**
 * Función para hacer logout
 */
function hacerLogout() {
    // Registrar logout
    if (estaAutenticado()) {
        $pdo = connectDatabase();
        if ($pdo) {
            try {
                $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
                $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
                
                $stmt = $pdo->prepare("INSERT INTO log_seguimiento (session_id, ip_address, user_agent, pagina_visitada, datos_adicionales) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    'admin_logout_' . uniqid(),
                    $ip,
                    $user_agent,
                    'admin_logout',
                    json_encode([
                        'accion' => 'LOGOUT',
                        'usuario_id' => $_SESSION['admin_usuario_id'],
                        'fecha' => date('Y-m-d H:i:s')
                    ])
                ]);
            } catch (Exception $e) {
                error_log("Error registrando logout: " . $e->getMessage());
            }
        }
    }
    
    // Destruir sesión
    session_destroy();
    session_start();
}

/**
 * Función para requerir autenticación
 * Redirige a login si no está autenticado
 */
function requerirAutenticacion() {
    if (!estaAutenticado()) {
        header('Location: login.php');
        exit;
    }
}

// Procesar logout si se solicita
if (isset($_GET['logout'])) {
    hacerLogout();
    header('Location: login.php');
    exit;
}

// Procesar login si se envía el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $usuario = trim($_POST['usuario'] ?? '');
    $clave = trim($_POST['clave'] ?? '');
    
    if (!empty($usuario) && !empty($clave)) {
        $usuario_data = verificarUsuario($usuario, $clave);
        
        if ($usuario_data) {
            // Login exitoso
            $_SESSION['admin_usuario_id'] = $usuario_data['id'];
            $_SESSION['admin_usuario_nombre'] = $usuario_data['nombre'];
            $_SESSION['admin_usuario_login'] = $usuario_data['usuario'];
            
            // Redirigir al dashboard
            header('Location: index.php');
            exit;
        } else {
            $error_login = 'Usuario o contraseña incorrectos';
        }
    } else {
        $error_login = 'Por favor complete todos los campos';
    }
}
?>
