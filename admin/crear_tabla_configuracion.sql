-- CREAR TABLA DE CONFIGURACIÓN DEL SISTEMA - VESTITELA
-- Este archivo crea la tabla para almacenar configuraciones globales

-- Crear tabla de configuración
CREATE TABLE IF NOT EXISTS `configuracion_sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(100) NOT NULL,
  `valor` text NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `tipo` enum('texto','numero','email','telefono','url','boolean') DEFAULT 'texto',
  `categoria` varchar(50) DEFAULT 'general',
  `fecha_creacion` timestamp DEFAULT CURRENT_TIMESTAMP,
  `fecha_actualizacion` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clave` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar configuraciones iniciales
INSERT INTO `configuracion_sistema` (`clave`, `valor`, `descripcion`, `tipo`, `categoria`) VALUES
('telefono_principal', '+507 3680-5249', 'Número de teléfono principal del negocio', 'telefono', 'contacto'),
('whatsapp_numero', '50736805249', 'Número de WhatsApp (sin + ni espacios)', 'telefono', 'contacto'),
('email_principal', 'info@vestitela.com', 'Email principal de contacto', 'email', 'contacto'),
('direccion_principal', 'Panamá, Panamá', 'Dirección principal del negocio', 'texto', 'contacto'),
('nombre_empresa', 'Vestitela', 'Nombre de la empresa', 'texto', 'general'),
('slogan_empresa', 'Tu estilo, nuestra pasión', 'Slogan o lema de la empresa', 'texto', 'general'),
('horario_atencion', 'Lunes a Viernes: 9:00 AM - 6:00 PM', 'Horario de atención al cliente', 'texto', 'contacto'),
('redes_sociales_facebook', 'https://facebook.com/vestitela', 'URL de Facebook', 'url', 'redes_sociales'),
('redes_sociales_instagram', 'https://instagram.com/vestitela', 'URL de Instagram', 'url', 'redes_sociales'),
('redes_sociales_twitter', 'https://twitter.com/vestitela', 'URL de Twitter', 'url', 'redes_sociales'),
('moneda', 'USD', 'Moneda principal del sitio', 'texto', 'general'),
('impuesto_porcentaje', '7', 'Porcentaje de impuesto aplicable', 'numero', 'general'),
('envio_gratis_minimo', '50', 'Monto mínimo para envío gratis', 'numero', 'general'),
('politica_devolucion_dias', '30', 'Días permitidos para devoluciones', 'numero', 'general'),
('mantenimiento_modo', '0', 'Modo mantenimiento (0=no, 1=si)', 'boolean', 'sistema'),
('mensaje_mantenimiento', 'Sitio en mantenimiento. Volveremos pronto.', 'Mensaje de mantenimiento', 'texto', 'sistema');

-- Crear índices para mejor rendimiento
CREATE INDEX `idx_categoria` ON `configuracion_sistema` (`categoria`);
CREATE INDEX `idx_tipo` ON `configuracion_sistema` (`tipo`);
