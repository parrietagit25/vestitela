<?php
/**
 * CLASE DE CONFIGURACIÓN DEL SISTEMA - VESTITELA
 * 
 * Maneja todas las configuraciones globales del sistema
 * de manera centralizada y eficiente
 */

class ConfiguracionSistema {
    private static $instance = null;
    private $configuraciones = [];
    private $pdo;
    
    private function __construct() {
        $this->pdo = connectDatabase();
        $this->cargarConfiguraciones();
    }
    
    /**
     * Obtener instancia única (Singleton)
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Cargar todas las configuraciones desde la base de datos
     */
    private function cargarConfiguraciones() {
        try {
            $stmt = $this->pdo->query("SELECT clave, valor, tipo FROM configuracion_sistema");
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $this->configuraciones[$row['clave']] = $this->convertirValor($row['valor'], $row['tipo']);
            }
        } catch (Exception $e) {
            error_log("Error cargando configuraciones: " . $e->getMessage());
        }
    }
    
    /**
     * Convertir valor según el tipo
     */
    private function convertirValor($valor, $tipo) {
        switch ($tipo) {
            case 'numero':
                return is_numeric($valor) ? (float)$valor : 0;
            case 'boolean':
                return (bool)$valor;
            case 'telefono':
                return trim($valor);
            default:
                return $valor;
        }
    }
    
    /**
     * Obtener valor de configuración
     */
    public function obtener($clave, $valorPorDefecto = null) {
        return $this->configuraciones[$clave] ?? $valorPorDefecto;
    }
    
    /**
     * Obtener número de teléfono principal
     */
    public function obtenerTelefonoPrincipal() {
        return $this->obtener('telefono_principal', '+507 3680-5249');
    }
    
    /**
     * Obtener número de WhatsApp
     */
    public function obtenerWhatsApp() {
        return $this->obtener('whatsapp_numero', '50736805249');
    }
    
    /**
     * Obtener email principal
     */
    public function obtenerEmailPrincipal() {
        return $this->obtener('email_principal', 'info@vestitela.com');
    }
    
    /**
     * Obtener dirección principal
     */
    public function obtenerDireccionPrincipal() {
        return $this->obtener('direccion_principal', 'Panamá, Panamá');
    }
    
    /**
     * Obtener nombre de la empresa
     */
    public function obtenerNombreEmpresa() {
        return $this->obtener('nombre_empresa', 'Vestitela');
    }
    
    /**
     * Obtener slogan de la empresa
     */
    public function obtenerSloganEmpresa() {
        return $this->obtener('slogan_empresa', 'Tu estilo, nuestra pasión');
    }
    
    /**
     * Obtener horario de atención
     */
    public function obtenerHorarioAtencion() {
        return $this->obtener('horario_atencion', 'Lunes a Viernes: 9:00 AM - 6:00 PM');
    }
    
    /**
     * Obtener todas las configuraciones
     */
    public function obtenerTodas() {
        return $this->configuraciones;
    }
    
    /**
     * Obtener configuraciones por categoría
     */
    public function obtenerPorCategoria($categoria) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM configuracion_sistema WHERE categoria = ? ORDER BY clave");
            $stmt->execute([$categoria]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error obteniendo configuraciones por categoría: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Actualizar configuración
     */
    public function actualizar($clave, $valor) {
        try {
            $stmt = $this->pdo->prepare("UPDATE configuracion_sistema SET valor = ?, fecha_actualizacion = NOW() WHERE clave = ?");
            $resultado = $stmt->execute([$valor, $clave]);
            
            if ($resultado) {
                // Actualizar en memoria
                $this->configuraciones[$clave] = $valor;
                return true;
            }
            return false;
        } catch (Exception $e) {
            error_log("Error actualizando configuración: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Actualizar múltiples configuraciones
     */
    public function actualizarMultiples($configuraciones) {
        try {
            $this->pdo->beginTransaction();
            
            foreach ($configuraciones as $clave => $valor) {
                $stmt = $this->pdo->prepare("UPDATE configuracion_sistema SET valor = ?, fecha_actualizacion = NOW() WHERE clave = ?");
                $stmt->execute([$valor, $clave]);
                
                // Actualizar en memoria
                $this->configuraciones[$clave] = $valor;
            }
            
            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("Error actualizando múltiples configuraciones: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Recargar configuraciones desde la base de datos
     */
    public function recargar() {
        $this->configuraciones = [];
        $this->cargarConfiguraciones();
    }
    
    /**
     * Verificar si existe una configuración
     */
    public function existe($clave) {
        return isset($this->configuraciones[$clave]);
    }
    
    /**
     * Obtener información completa de una configuración
     */
    public function obtenerInfo($clave) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM configuracion_sistema WHERE clave = ?");
            $stmt->execute([$clave]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            error_log("Error obteniendo info de configuración: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Crear nueva configuración
     */
    public function crear($clave, $valor, $descripcion = '', $tipo = 'texto', $categoria = 'general') {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO configuracion_sistema (clave, valor, descripcion, tipo, categoria) VALUES (?, ?, ?, ?, ?)");
            $resultado = $stmt->execute([$clave, $valor, $descripcion, $tipo, $categoria]);
            
            if ($resultado) {
                $this->configuraciones[$clave] = $valor;
                return true;
            }
            return false;
        } catch (Exception $e) {
            error_log("Error creando configuración: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Eliminar configuración
     */
    public function eliminar($clave) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM configuracion_sistema WHERE clave = ?");
            $resultado = $stmt->execute([$clave]);
            
            if ($resultado) {
                unset($this->configuraciones[$clave]);
                return true;
            }
            return false;
        } catch (Exception $e) {
            error_log("Error eliminando configuración: " . $e->getMessage());
            return false;
        }
    }
}

// Función helper para uso rápido
function obtenerConfiguracion($clave, $valorPorDefecto = null) {
    return ConfiguracionSistema::getInstance()->obtener($clave, $valorPorDefecto);
}

// Función helper para teléfono principal
function obtenerTelefonoPrincipal() {
    return ConfiguracionSistema::getInstance()->obtenerTelefonoPrincipal();
}

// Función helper para WhatsApp
function obtenerWhatsApp() {
    return ConfiguracionSistema::getInstance()->obtenerWhatsApp();
}
?>
