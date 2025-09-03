<?php 
require_once 'includes/visitor_tracker.php';
require_once 'config/database.php';
require_once 'includes/ConfiguracionSistema.php';

// Inicializar la configuración del sistema
$configSistema = ConfiguracionSistema::getInstance();
?>
<footer class="main">
    <section class="newsletter p-30 text-white wow fadeIn animated">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 mb-md-3 mb-lg-0">
                    <div class="row align-items-center">
                        <div class="col flex-horizontal-center">
                            <img class="icon-email" src="assets/imgs/theme/icons/icon-email.svg" alt="">
                            <h4 class="font-size-20 mb-0 ml-3">Suscríbete al Boletín</h4>
                        </div>
                        <div class="col my-4 my-md-0 des">
                            <h5 class="font-size-15 ml-4 mb-0">...y recibe <strong>ofertas exclusivas y descuentos especiales.</strong></h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <!-- Subscribe Form -->
                    <form class="form-subcriber d-flex wow fadeIn animated">
                        <input type="email" class="form-control bg-white font-small" placeholder="Tu correo electrónico">
                        <button class="btn bg-dark text-white" type="submit">Suscribirse</button>
                    </form>
                    <!-- End Subscribe Form -->
                </div>
            </div>
        </div>
    </section>
    <section class="section-padding footer-mid">
        <div class="container pt-15 pb-20">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="widget-about font-md mb-md-5 mb-lg-0">
                        <div class="logo logo-width-1 wow fadeIn animated">
                            <a href="index.html"><img src="assets/imgs/theme/logo.png" alt="logo"></a>
                        </div>
                        <h5 class="mt-20 mb-10 fw-600 text-grey-4 wow fadeIn animated">Contact</h5>
                        <p class="wow fadeIn animated">
                            <strong>Address: </strong><?= obtenerConfiguracion('direccion_principal', 'Panamá, República de Panamá') ?>
                        </p>
                        <p class="wow fadeIn animated">
                            <strong>Phone: </strong><?= obtenerTelefonoPrincipal() ?>
                        </p>
                        <p class="wow fadeIn animated">
                            <strong>Email: </strong><?= obtenerConfiguracion('email_principal', 'info@vestitela.com') ?>
                        </p>
                        <p class="wow fadeIn animated">
                            <strong>Hours: </strong><?= obtenerConfiguracion('horario_atencion', '9:00 - 18:00, Lun - Sáb') ?>
                        </p>
                        <h5 class="mb-10 mt-30 fw-600 text-grey-4 wow fadeIn animated">Follow Us</h5>
                        <div class="mobile-social-icon wow fadeIn animated mb-sm-5 mb-md-0">
                            <a href="#"><img src="assets/imgs/theme/icons/icon-facebook.svg" alt=""></a>
                            <a href="#"><img src="assets/imgs/theme/icons/icon-twitter.svg" alt=""></a>
                            <a href="#"><img src="assets/imgs/theme/icons/icon-instagram.svg" alt=""></a>
                            <a href="#"><img src="assets/imgs/theme/icons/icon-pinterest.svg" alt=""></a>
                            <a href="#"><img src="assets/imgs/theme/icons/icon-youtube.svg" alt=""></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3">
                    <h5 class="widget-title wow fadeIn animated">Acerca de</h5>
                    <ul class="footer-list wow fadeIn animated mb-sm-5 mb-md-0">
                        <li><a href="sobre-nosotros.php">Sobre Nosotros</a></li>
                        <li><a href="terminos-condiciones.php">Términos y Condiciones</a></li>
                        <li><a href="contacto.php">Contáctanos</a></li>
                    </ul>
                </div>
                <div class="col-lg-2  col-md-3">
                    <h5 class="widget-title wow fadeIn animated">Politicas</h5>
                    <ul class="footer-list wow fadeIn animated">
                        <li><a href="politica-cupones.php">Politica de Devoluciones</a></li>
                        <li><a href="politica-privacidad.php">Política de Privacidad</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="widget-title wow fadeIn animated">Metodos de Pago</h5>
                    <div class="row">
                        <div class="col-md-4 col-lg-12 mt-md-3 mt-lg-0">
                            <p class="mb-20 wow fadeIn animated">Pasarelas de Pago Seguras</p>
                            <img class="wow fadeIn animated" src="assets/imgs/theme/payment-method.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="container pb-20 wow fadeIn animated">
        <div class="row">
            <div class="col-12 mb-20">
                <div class="footer-bottom"></div>
            </div>
            <div class="col-lg-6">
                <p class="float-md-left font-sm text-muted mb-0">&copy; <?php echo date('Y'); ?>, <strong class="text-brand">Vestitela</strong> - Plataforma de Ofertas Panameña </p>
            </div>
            <div class="col-lg-6">
                <p class="text-lg-end text-start font-sm text-muted mb-0">
                    Desarrollado para <strong>Vestitela</strong>. Todos los derechos reservados
                </p>
            </div>
        </div>
    </div>
</footer>

<!-- Font Awesome para el icono de WhatsApp -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome-free/6.4.0/css/all.min.css">

<!-- Botón de WhatsApp Flotante -->
<div class="whatsapp-float">
                        <a href="https://wa.me/<?= obtenerWhatsApp() ?>?text=Hola%20<?= urlencode(obtenerConfiguracion('nombre_empresa', 'Vestitela')) ?>,%20me%20interesa%20saber%20más%20sobre%20sus%20productos" 
       target="_blank" 
       rel="noopener noreferrer"
       class="whatsapp-button"
       aria-label="Contactar por WhatsApp">
        <!-- Icono Font Awesome -->
        <i class="fab fa-whatsapp"></i>
        
        <!-- Icono SVG como respaldo -->
        <svg class="whatsapp-svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
        </svg>
        
        <span class="whatsapp-tooltip">¡Chatea con nosotros!</span>
    </a>
    <div class="whatsapp-text">WhatsApp</div>
</div>

<style>
    /* Estilos para el botón de WhatsApp flotante */
    .whatsapp-float {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
        animation: whatsapp-bounce 2s infinite;
    }
    
    .whatsapp-button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        background: #25d366;
        color: white;
        border-radius: 50%;
        text-decoration: none;
        box-shadow: 0 6px 20px rgba(37, 211, 102, 0.5);
        transition: all 0.3s ease;
        position: relative;
        border: 3px solid white;
    }
    
    .whatsapp-button:hover {
        background: #128c7e;
        transform: scale(1.15);
        box-shadow: 0 8px 25px rgba(37, 211, 102, 0.7);
        color: white;
        border-color: #128c7e;
    }
    
    .whatsapp-button i {
        font-size: 28px;
        display: block;
    }
    
    .whatsapp-svg {
        width: 28px;
        height: 28px;
        display: none;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    
    /* Si Font Awesome no carga, mostrar el SVG */
    .whatsapp-button:not(:has(.fab)) .whatsapp-svg {
        display: block;
    }
    
    .whatsapp-button:not(:has(.fab)) i {
        display: none;
    }
    
    .whatsapp-text {
        text-align: center;
        color: #25d366;
        font-weight: bold;
        font-size: 12px;
        margin-top: 5px;
        text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        background: white;
        padding: 3px 8px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        white-space: nowrap;
    }
    
    .whatsapp-tooltip {
        position: absolute;
        right: 70px;
        top: 50%;
        transform: translateY(-50%);
        background: #333;
        color: white;
        padding: 8px 12px;
        border-radius: 6px;
        font-size: 14px;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        pointer-events: none;
    }
    
    .whatsapp-tooltip::after {
        content: '';
        position: absolute;
        right: -5px;
        top: 50%;
        transform: translateY(-50%);
        border: 5px solid transparent;
        border-left-color: #333;
    }
    
    .whatsapp-button:hover .whatsapp-tooltip {
        opacity: 1;
        visibility: visible;
        right: 75px;
    }
    
    /* Animación de rebote */
    @keyframes whatsapp-bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-10px);
        }
        60% {
            transform: translateY(-5px);
        }
    }
    
    /* Responsive para móviles */
    @media (max-width: 768px) {
        .whatsapp-float {
            bottom: 20px;
            right: 20px;
        }
        
        .whatsapp-button {
            width: 60px;
            height: 60px;
        }
        
        .whatsapp-button i {
            font-size: 26px;
        }
        
        .whatsapp-svg {
            width: 26px;
            height: 26px;
        }
        
        .whatsapp-text {
            font-size: 11px;
            padding: 2px 6px;
        }
        
        .whatsapp-tooltip {
            display: none;
        }
    }
    
    /* Efecto de pulso para llamar la atención */
    .whatsapp-button::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 50%;
        background: rgba(37, 211, 102, 0.3);
        animation: whatsapp-pulse 2s infinite;
    }
    
    @keyframes whatsapp-pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        100% {
            transform: scale(1.5);
            opacity: 0;
        }
    }
    
    /* Ocultar completamente el botón scroll to top */
    #scrollUp {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
        position: absolute !important;
        left: -9999px !important;
        top: -9999px !important;
    }
</style>