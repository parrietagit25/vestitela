-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-09-2025 a las 16:30:53
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `vestitela_db`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_buscar_productos` (IN `p_termino` VARCHAR(255), IN `p_categoria` VARCHAR(100), IN `p_precio_min` DECIMAL(10,2), IN `p_precio_max` DECIMAL(10,2))   BEGIN
    SELECT 
        p.*,
        c.nombre as categoria_nombre,
        (SELECT imagen_url FROM imagenes_productos ip WHERE ip.producto_id = p.id AND ip.tipo = 'principal' LIMIT 1) as imagen_principal_url
    FROM productos p
    LEFT JOIN categorias c ON p.categoria = c.nombre
    WHERE p.status = 'activo'
        AND (p_termino IS NULL OR p.nombre LIKE CONCAT('%', p_termino, '%') OR p.descripcion LIKE CONCAT('%', p_termino, '%'))
        AND (p_categoria IS NULL OR p.categoria = p_categoria)
        AND (p_precio_min IS NULL OR p.precio >= p_precio_min)
        AND (p_precio_max IS NULL OR p.precio <= p_precio_max)
    ORDER BY p.destacado DESC, p.fecha_creacion DESC;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_obtener_stats_visitantes` (IN `p_fecha_inicio` DATE, IN `p_fecha_fin` DATE)   BEGIN
    SELECT 
        DATE(fecha_visita) as fecha,
        COUNT(DISTINCT session_id) as visitantes_unicos,
        COUNT(*) as total_paginas_vistas,
        AVG(tiempo_estancia) as tiempo_promedio_pagina,
        COUNT(CASE WHEN dispositivo_tipo = 'mobile' THEN 1 END) as visitas_mobile,
        COUNT(CASE WHEN dispositivo_tipo = 'desktop' THEN 1 END) as visitas_desktop,
        COUNT(CASE WHEN dispositivo_tipo = 'tablet' THEN 1 END) as visitas_tablet,
        COUNT(DISTINCT ip_address) as ips_unicas
    FROM log_seguimiento 
    WHERE fecha_visita BETWEEN p_fecha_inicio AND p_fecha_fin
    GROUP BY DATE(fecha_visita)
    ORDER BY fecha DESC;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_registrar_visita` (IN `p_session_id` VARCHAR(255), IN `p_ip_address` VARCHAR(45), IN `p_user_agent` TEXT, IN `p_pagina_visitada` VARCHAR(255), IN `p_url_completa` TEXT, IN `p_referer` TEXT, IN `p_dispositivo_tipo` ENUM('desktop','mobile','tablet'), IN `p_navegador` VARCHAR(100), IN `p_sistema_operativo` VARCHAR(100), IN `p_resolucion_pantalla` VARCHAR(20), IN `p_idioma` VARCHAR(10))   BEGIN
    -- Insertar en log de seguimiento
    INSERT INTO log_seguimiento (
        session_id, ip_address, user_agent, pagina_visitada, url_completa, 
        referer, dispositivo_tipo, navegador, sistema_operativo, 
        resolucion_pantalla, idioma
    ) VALUES (
        p_session_id, p_ip_address, p_user_agent, p_pagina_visitada, p_url_completa,
        p_referer, p_dispositivo_tipo, p_navegador, p_sistema_operativo,
        p_resolucion_pantalla, p_idioma
    );
    
    -- Actualizar o crear sesión del visitante
    INSERT INTO sesiones_visitantes (
        session_id, ip_address, total_paginas_visitadas, fecha_ultima_actividad,
        dispositivo_tipo, navegador, sistema_operativo
    ) VALUES (
        p_session_id, p_ip_address, 1, NOW(), p_dispositivo_tipo, p_navegador, p_sistema_operativo
    )
    ON DUPLICATE KEY UPDATE
        total_paginas_visitadas = total_paginas_visitadas + 1,
        fecha_ultima_actividad = NOW();
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `orden` int(11) DEFAULT 0,
  `activa` tinyint(1) DEFAULT 1,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `imagen`, `orden`, `activa`, `fecha_creacion`) VALUES
(1, 'Telas', 'Telas de todo tipo', NULL, 1, 1, '2025-08-28 02:20:41'),
(2, 'Ropa', 'Ropa de todo tipo', NULL, 2, 1, '2025-08-28 02:20:41');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_sistema`
--

CREATE TABLE `configuracion_sistema` (
  `id` int(11) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `valor` text NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `tipo` enum('texto','numero','email','telefono','url','boolean') DEFAULT 'texto',
  `categoria` varchar(50) DEFAULT 'general',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configuracion_sistema`
--

INSERT INTO `configuracion_sistema` (`id`, `clave`, `valor`, `descripcion`, `tipo`, `categoria`, `fecha_creacion`, `fecha_actualizacion`) VALUES
(1, 'telefono_principal', '+507 6672-3482', 'Número de teléfono principal del negocio', 'telefono', 'contacto', '2025-08-28 15:06:08', '2025-08-28 15:07:37'),
(2, 'whatsapp_numero', '50766723482', 'Número de WhatsApp (sin + ni espacios)', 'telefono', 'contacto', '2025-08-28 15:06:08', '2025-08-28 15:07:37'),
(3, 'email_principal', 'info@vestitela.com', 'Email principal de contacto', 'email', 'contacto', '2025-08-28 15:06:08', '2025-08-28 15:07:37'),
(4, 'direccion_principal', 'Panamá, Panamá', 'Dirección principal del negocio', 'texto', 'contacto', '2025-08-28 15:06:08', '2025-08-28 15:07:37'),
(5, 'nombre_empresa', 'Vestitela', 'Nombre de la empresa', 'texto', 'general', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(6, 'slogan_empresa', 'Tu estilo, nuestra pasión', 'Slogan o lema de la empresa', 'texto', 'general', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(7, 'horario_atencion', 'Lunes a Viernes: 8:00 AM - 5:00 PM', 'Horario de atención al cliente', 'texto', 'contacto', '2025-08-28 15:06:08', '2025-08-28 15:07:37'),
(8, 'redes_sociales_facebook', 'https://facebook.com/vestitela', 'URL de Facebook', 'url', 'redes_sociales', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(9, 'redes_sociales_instagram', 'https://instagram.com/vestitela', 'URL de Instagram', 'url', 'redes_sociales', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(10, 'redes_sociales_twitter', 'https://twitter.com/vestitela', 'URL de Twitter', 'url', 'redes_sociales', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(11, 'moneda', 'USD', 'Moneda principal del sitio', 'texto', 'general', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(12, 'impuesto_porcentaje', '7', 'Porcentaje de impuesto aplicable', 'numero', 'general', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(13, 'envio_gratis_minimo', '50', 'Monto mínimo para envío gratis', 'numero', 'general', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(14, 'politica_devolucion_dias', '30', 'Días permitidos para devoluciones', 'numero', 'general', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(15, 'mantenimiento_modo', '0', 'Modo mantenimiento (0=no, 1=si)', 'boolean', 'sistema', '2025-08-28 15:06:08', '2025-08-28 15:06:08'),
(16, 'mensaje_mantenimiento', 'Sitio en mantenimiento. Volveremos pronto.', 'Mensaje de mantenimiento', 'texto', 'sistema', '2025-08-28 15:06:08', '2025-08-28 15:06:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `imagenes_productos`
--

CREATE TABLE `imagenes_productos` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `imagen_url` varchar(255) NOT NULL,
  `orden` int(11) DEFAULT 0,
  `tipo` enum('principal','secundaria','galeria') DEFAULT 'secundaria',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `imagenes_productos`
--

INSERT INTO `imagenes_productos` (`id`, `producto_id`, `imagen_url`, `orden`, `tipo`, `fecha_creacion`) VALUES
(8, 10, 'uploads/productos/68b06abf78e91_1756392127.jpg', 0, 'galeria', '2025-08-28 14:42:07'),
(9, 10, 'uploads/productos/68b06acbe756c_1756392139.jpg', 3, 'galeria', '2025-08-28 14:42:19'),
(10, 11, 'uploads/productos/68b07f30dac97_1756397360.jpg', 0, 'galeria', '2025-08-28 16:09:20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `log_seguimiento`
--

CREATE TABLE `log_seguimiento` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `pais` varchar(100) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `timezone` varchar(100) DEFAULT NULL,
  `pagina_visitada` varchar(255) DEFAULT NULL,
  `url_completa` text DEFAULT NULL,
  `metodo_http` varchar(10) DEFAULT NULL,
  `referer` text DEFAULT NULL,
  `tiempo_estancia` int(11) DEFAULT 0,
  `fecha_visita` timestamp NOT NULL DEFAULT current_timestamp(),
  `dispositivo_tipo` enum('desktop','mobile','tablet') DEFAULT 'desktop',
  `navegador` varchar(100) DEFAULT NULL,
  `sistema_operativo` varchar(100) DEFAULT NULL,
  `resolucion_pantalla` varchar(20) DEFAULT NULL,
  `idioma` varchar(10) DEFAULT NULL,
  `cookies_habilitadas` tinyint(1) DEFAULT 1,
  `javascript_habilitado` tinyint(1) DEFAULT 1,
  `datos_adicionales` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`datos_adicionales`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `log_seguimiento`
--

INSERT INTO `log_seguimiento` (`id`, `session_id`, `ip_address`, `user_agent`, `pais`, `ciudad`, `region`, `timezone`, `pagina_visitada`, `url_completa`, `metodo_http`, `referer`, `tiempo_estancia`, `fecha_visita`, `dispositivo_tipo`, `navegador`, `sistema_operativo`, `resolucion_pantalla`, `idioma`, `cookies_habilitadas`, `javascript_habilitado`, `datos_adicionales`) VALUES
(1, 'sess_001', '192.168.1.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'Panamá', 'Ciudad de Panamá', NULL, NULL, 'index.php', NULL, NULL, NULL, 0, '2025-08-28 02:20:41', 'desktop', 'Chrome', 'Windows 10', NULL, NULL, 1, 1, NULL),
(2, 'sess_001', '192.168.1.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36', 'Panamá', 'Ciudad de Panamá', NULL, NULL, 'producto-detalle.php', NULL, NULL, NULL, 0, '2025-08-28 02:20:41', 'desktop', 'Chrome', 'Windows 10', NULL, NULL, 1, 1, NULL),
(3, 'sess_002', '192.168.1.2', 'Mozilla/5.0 (iPhone; CPU iPhone OS 14_7_1 like Mac OS X)', 'Panamá', 'Panamá Oeste', NULL, NULL, 'index.php', NULL, NULL, NULL, 0, '2025-08-28 02:20:41', 'mobile', 'Safari', 'iOS 14', NULL, NULL, 1, 1, NULL),
(4, 'sess_003', '192.168.1.3', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7)', 'Panamá', 'Ciudad de Panamá', NULL, NULL, 'como-funciona.php', NULL, NULL, NULL, 0, '2025-08-28 02:20:41', 'desktop', 'Firefox', 'macOS', NULL, NULL, 1, 1, NULL),
(5, 'admin_login_68afc7a0b035a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, 'admin_login', NULL, NULL, NULL, 0, '2025-08-28 03:06:08', 'desktop', NULL, NULL, NULL, NULL, 1, 1, '{\"accion\":\"LOGIN_EXITOSO\",\"usuario_id\":1,\"usuario_intentado\":\"\",\"fecha\":\"2025-08-28 05:06:08\"}'),
(6, 'admin_logout_68afd4599657c', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, 'admin_logout', NULL, NULL, NULL, 0, '2025-08-28 04:00:25', 'desktop', NULL, NULL, NULL, NULL, 1, 1, '{\"accion\":\"LOGOUT\",\"usuario_id\":1,\"fecha\":\"2025-08-28 06:00:25\"}'),
(7, 'admin_login_68afd477b7e7f', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, 'admin_login', NULL, NULL, NULL, 0, '2025-08-28 04:00:55', 'desktop', NULL, NULL, NULL, NULL, 1, 1, '{\"accion\":\"LOGIN_EXITOSO\",\"usuario_id\":1,\"usuario_intentado\":\"\",\"fecha\":\"2025-08-28 06:00:55\"}'),
(8, 'admin_login_68b055426e1f7', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, 'admin_login', NULL, NULL, NULL, 0, '2025-08-28 13:10:26', 'desktop', NULL, NULL, NULL, NULL, 1, 1, '{\"accion\":\"LOGIN_EXITOSO\",\"usuario_id\":1,\"usuario_intentado\":\"\",\"fecha\":\"2025-08-28 15:10:26\"}'),
(9, 'admin_logout_68b07ea9394bf', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, 'admin_logout', NULL, NULL, NULL, 0, '2025-08-28 16:07:05', 'desktop', NULL, NULL, NULL, NULL, 1, 1, '{\"accion\":\"LOGOUT\",\"usuario_id\":1,\"fecha\":\"2025-08-28 18:07:05\"}'),
(10, 'admin_login_68b07eae2f819', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', NULL, NULL, NULL, NULL, 'admin_login', NULL, NULL, NULL, 0, '2025-08-28 16:07:10', 'desktop', NULL, NULL, NULL, NULL, 1, 1, '{\"accion\":\"LOGIN_EXITOSO\",\"usuario_id\":1,\"usuario_intentado\":\"\",\"fecha\":\"2025-08-28 18:07:10\"}');

--
-- Disparadores `log_seguimiento`
--
DELIMITER $$
CREATE TRIGGER `tr_actualizar_tiempo_sesion` BEFORE INSERT ON `log_seguimiento` FOR EACH ROW BEGIN
    DECLARE ultima_visita TIMESTAMP;
    DECLARE tiempo_transcurrido INT;
    
    -- Obtener la última visita de esta sesión
    SELECT MAX(fecha_visita) INTO ultima_visita
    FROM log_seguimiento 
    WHERE session_id = NEW.session_id;
    
    -- Calcular tiempo transcurrido en segundos
    IF ultima_visita IS NOT NULL THEN
        SET tiempo_transcurrido = TIMESTAMPDIFF(SECOND, ultima_visita, NOW());
        
        -- Actualizar tiempo de estancia de la visita anterior
        UPDATE log_seguimiento 
        SET tiempo_estancia = tiempo_transcurrido
        WHERE session_id = NEW.session_id 
        AND fecha_visita = ultima_visita;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `categoria` varchar(100) DEFAULT NULL,
  `imagen_principal` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `status` enum('activo','inactivo','agotado','borrador') DEFAULT 'activo',
  `destacado` tinyint(1) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `condiciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `categoria`, `imagen_principal`, `stock`, `status`, `destacado`, `fecha_creacion`, `fecha_actualizacion`, `condiciones`) VALUES
(1, 'Tela Oxford', 'Tela Oxford', 25.00, 'Telas', 'uploads/productos/principal_68afd9a79a9b9_1756354983.jpg', 100, 'activo', 1, '2025-08-28 02:20:41', '2025-08-28 04:23:03', 'comprar minimo 5 royos'),
(2, 'Tela Sutin', 'Tela Sutin', 35.00, 'Telas', 'uploads/productos/principal_68afd9d3c4a0b_1756355027.jpg', 50, 'activo', 1, '2025-08-28 02:20:41', '2025-08-28 04:23:47', 'Tela Sutin'),
(5, 'Tela Sutin', 'Tela Drill', 20.00, 'Telas', 'uploads/productos/principal_68afd8743134a_1756354676.jpg', 99, 'activo', 0, '2025-08-28 04:17:56', '2025-08-28 04:22:29', 'Tela Drill'),
(7, 'uniforme de mujer', 'uniforme', 10.00, 'Ropa', 'uploads/productos/principal_68b069d62dc0a_1756391894.jpg', 150, 'activo', 0, '2025-08-28 14:38:14', '2025-08-28 14:38:14', 'uniforme'),
(8, 'uniforme de hombre', 'uniforme', 5.00, 'Ropa', 'uploads/productos/principal_68b06a1d8d5f8_1756391965.png', 980, 'activo', 0, '2025-08-28 14:39:25', '2025-08-28 14:39:25', 'venta minima 50 piezas'),
(9, 'Pantalon ', 'Pantalon', 8.00, 'Ropa', 'uploads/productos/principal_68b06a56c9668_1756392022.png', 150, 'activo', 0, '2025-08-28 14:40:22', '2025-08-28 14:40:22', 'venta minima 30 piezas'),
(10, 'Telas Varias', 'Surtido de telas ', 20.00, 'Telas', 'uploads/productos/principal_68b06ab3bae5d_1756392115.jpg', 1500, 'activo', 0, '2025-08-28 14:41:55', '2025-08-28 14:41:55', 'minimo de venta, 30 royos'),
(11, 'Scal', 'tela scal', 15.00, 'Telas', 'uploads/productos/principal_68b07f2032ff6_1756397344.jpg', 900, 'activo', 0, '2025-08-28 16:09:04', '2025-08-28 16:09:04', 'venta minima 50 royos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sesiones_visitantes`
--

CREATE TABLE `sesiones_visitantes` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `fecha_inicio` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_ultima_actividad` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `total_paginas_visitadas` int(11) DEFAULT 1,
  `tiempo_total_sesion` int(11) DEFAULT 0,
  `dispositivo_tipo` enum('desktop','mobile','tablet') DEFAULT 'desktop',
  `navegador` varchar(100) DEFAULT NULL,
  `sistema_operativo` varchar(100) DEFAULT NULL,
  `pais` varchar(100) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `es_visitante_recurrente` tinyint(1) DEFAULT 0,
  `datos_adicionales` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`datos_adicionales`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `sesiones_visitantes`
--

INSERT INTO `sesiones_visitantes` (`id`, `session_id`, `ip_address`, `fecha_inicio`, `fecha_ultima_actividad`, `total_paginas_visitadas`, `tiempo_total_sesion`, `dispositivo_tipo`, `navegador`, `sistema_operativo`, `pais`, `ciudad`, `es_visitante_recurrente`, `datos_adicionales`) VALUES
(1, 'sess_001', '192.168.1.1', '2025-08-28 02:20:41', '2025-08-28 02:20:41', 2, 180, 'desktop', 'Chrome', 'Windows 10', 'Panamá', 'Ciudad de Panamá', 0, NULL),
(2, 'sess_002', '192.168.1.2', '2025-08-28 02:20:41', '2025-08-28 02:20:41', 1, 45, 'mobile', 'Safari', 'iOS 14', 'Panamá', 'Panamá Oeste', 0, NULL),
(3, 'sess_003', '192.168.1.3', '2025-08-28 02:20:41', '2025-08-28 02:20:41', 1, 120, 'desktop', 'Firefox', 'macOS', 'Panamá', 'Ciudad de Panamá', 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `stat` enum('activo','inactivo','suspendido') DEFAULT 'activo',
  `fecha_log` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `nombre`, `clave`, `stat`, `fecha_log`) VALUES
(1, 'admin', 'Administrador del Sistema', 'admin123', 'activo', '2025-08-28 02:20:41'),
(2, 'demo_user', 'Usuario de Prueba', 'demo123', 'activo', '2025-08-28 03:47:36'),
(4, 'comercio2', 'Spa Belleza Total', 'spa123', 'activo', '2025-08-28 03:47:39');

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_analytics_visitantes`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_analytics_visitantes` (
`fecha` date
,`visitantes_unicos` bigint(21)
,`total_paginas_vistas` bigint(21)
,`tiempo_promedio_pagina` decimal(14,4)
,`visitas_mobile` bigint(21)
,`visitas_desktop` bigint(21)
,`visitas_tablet` bigint(21)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_dispositivos_navegadores`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_dispositivos_navegadores` (
`dispositivo_tipo` enum('desktop','mobile','tablet')
,`navegador` varchar(100)
,`sistema_operativo` varchar(100)
,`total_visitas` bigint(21)
,`visitantes_unicos` bigint(21)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_paginas_populares`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_paginas_populares` (
`pagina_visitada` varchar(255)
,`total_visitas` bigint(21)
,`visitantes_unicos` bigint(21)
,`tiempo_promedio` decimal(14,4)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_productos_activos`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_productos_activos` (
`id` int(11)
,`nombre` varchar(255)
,`descripcion` text
,`precio` decimal(10,2)
,`categoria` varchar(100)
,`imagen_principal` varchar(255)
,`stock` int(11)
,`status` enum('activo','inactivo','agotado','borrador')
,`destacado` tinyint(1)
,`fecha_creacion` timestamp
,`fecha_actualizacion` timestamp
,`condiciones` text
,`categoria_nombre` varchar(100)
,`imagen_principal_url` varchar(255)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `v_stats_categorias`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `v_stats_categorias` (
`categoria` varchar(100)
,`total_productos` bigint(21)
,`precio_promedio` decimal(14,6)
,`stock_total` decimal(32,0)
,`productos_destacados` bigint(21)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `v_analytics_visitantes`
--
DROP TABLE IF EXISTS `v_analytics_visitantes`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_analytics_visitantes`  AS SELECT cast(`log_seguimiento`.`fecha_visita` as date) AS `fecha`, count(distinct `log_seguimiento`.`session_id`) AS `visitantes_unicos`, count(0) AS `total_paginas_vistas`, avg(`log_seguimiento`.`tiempo_estancia`) AS `tiempo_promedio_pagina`, count(case when `log_seguimiento`.`dispositivo_tipo` = 'mobile' then 1 end) AS `visitas_mobile`, count(case when `log_seguimiento`.`dispositivo_tipo` = 'desktop' then 1 end) AS `visitas_desktop`, count(case when `log_seguimiento`.`dispositivo_tipo` = 'tablet' then 1 end) AS `visitas_tablet` FROM `log_seguimiento` GROUP BY cast(`log_seguimiento`.`fecha_visita` as date) ORDER BY cast(`log_seguimiento`.`fecha_visita` as date) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_dispositivos_navegadores`
--
DROP TABLE IF EXISTS `v_dispositivos_navegadores`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_dispositivos_navegadores`  AS SELECT `log_seguimiento`.`dispositivo_tipo` AS `dispositivo_tipo`, `log_seguimiento`.`navegador` AS `navegador`, `log_seguimiento`.`sistema_operativo` AS `sistema_operativo`, count(0) AS `total_visitas`, count(distinct `log_seguimiento`.`session_id`) AS `visitantes_unicos` FROM `log_seguimiento` GROUP BY `log_seguimiento`.`dispositivo_tipo`, `log_seguimiento`.`navegador`, `log_seguimiento`.`sistema_operativo` ORDER BY count(0) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_paginas_populares`
--
DROP TABLE IF EXISTS `v_paginas_populares`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_paginas_populares`  AS SELECT `log_seguimiento`.`pagina_visitada` AS `pagina_visitada`, count(0) AS `total_visitas`, count(distinct `log_seguimiento`.`session_id`) AS `visitantes_unicos`, avg(`log_seguimiento`.`tiempo_estancia`) AS `tiempo_promedio` FROM `log_seguimiento` GROUP BY `log_seguimiento`.`pagina_visitada` ORDER BY count(0) DESC ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_productos_activos`
--
DROP TABLE IF EXISTS `v_productos_activos`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_productos_activos`  AS SELECT `p`.`id` AS `id`, `p`.`nombre` AS `nombre`, `p`.`descripcion` AS `descripcion`, `p`.`precio` AS `precio`, `p`.`categoria` AS `categoria`, `p`.`imagen_principal` AS `imagen_principal`, `p`.`stock` AS `stock`, `p`.`status` AS `status`, `p`.`destacado` AS `destacado`, `p`.`fecha_creacion` AS `fecha_creacion`, `p`.`fecha_actualizacion` AS `fecha_actualizacion`, `p`.`condiciones` AS `condiciones`, `c`.`nombre` AS `categoria_nombre`, (select `ip`.`imagen_url` from `imagenes_productos` `ip` where `ip`.`producto_id` = `p`.`id` and `ip`.`tipo` = 'principal' limit 1) AS `imagen_principal_url` FROM (`productos` `p` left join `categorias` `c` on(`p`.`categoria` = `c`.`nombre`)) WHERE `p`.`status` = 'activo' ;

-- --------------------------------------------------------

--
-- Estructura para la vista `v_stats_categorias`
--
DROP TABLE IF EXISTS `v_stats_categorias`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_stats_categorias`  AS SELECT `productos`.`categoria` AS `categoria`, count(0) AS `total_productos`, avg(`productos`.`precio`) AS `precio_promedio`, sum(`productos`.`stock`) AS `stock_total`, count(case when `productos`.`destacado` = 1 then 1 end) AS `productos_destacados` FROM `productos` WHERE `productos`.`status` = 'activo' GROUP BY `productos`.`categoria` ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `configuracion_sistema`
--
ALTER TABLE `configuracion_sistema`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `clave` (`clave`);

--
-- Indices de la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- Indices de la tabla `log_seguimiento`
--
ALTER TABLE `log_seguimiento`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sesiones_visitantes`
--
ALTER TABLE `sesiones_visitantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `session_id` (`session_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `configuracion_sistema`
--
ALTER TABLE `configuracion_sistema`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `log_seguimiento`
--
ALTER TABLE `log_seguimiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `sesiones_visitantes`
--
ALTER TABLE `sesiones_visitantes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `imagenes_productos`
--
ALTER TABLE `imagenes_productos`
  ADD CONSTRAINT `imagenes_productos_ibfk_1` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
