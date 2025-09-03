<?php
/**
 * INCLUSIONES DEL HEADER - VESTITELA
 * 
 * Este archivo incluye todas las dependencias necesarias
 * para el funcionamiento del header
 */

// Incluir el rastreador de visitantes
require_once __DIR__ . '/visitor_tracker.php';

// Incluir la configuración de la base de datos
require_once __DIR__ . '/../config/database.php';

// Incluir la clase de configuración del sistema
require_once __DIR__ . '/ConfiguracionSistema.php';

// Inicializar la configuración del sistema
$configSistema = ConfiguracionSistema::getInstance();
?>
