<?php
// Incluir el head de la página
include 'head.php';
?>

<body>
    <!-- Incluir el header -->
    <?php include 'header.php'; ?>

    <!-- Contenido principal -->
    <main class="main-content">
        
<!-- FAQ: SOLO CONTENIDO, SIN HEAD/HEADER/FOOTER -->
<section class="mt-50">
  <div class="container">
    <!-- Hero -->
    <div class="text-center mb-40">
      <h1 class="mb-10">Preguntas <span class="text-brand">Frecuentes</span></h1>
      <p class="text-muted">Resuelve todas tus dudas sobre telas, mayoreo y nuestros servicios</p>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-pills justify-content-center gap-2 mb-30" id="faqTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active rounded-pill px-4" id="consumidores-tab" data-bs-toggle="pill"
                data-bs-target="#consumidores" type="button" role="tab" aria-controls="consumidores" aria-selected="true">
          Para Clientes <span class="badge bg-primary ms-2">8</span>
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link rounded-pill px-4" id="comercios-tab" data-bs-toggle="pill"
                data-bs-target="#comercios" type="button" role="tab" aria-controls="comercios" aria-selected="false">
          Para Mayoreo <span class="badge bg-primary ms-2">7</span>
        </button>
      </li>
    </ul>

    <div class="tab-content" id="faqTabsContent">
      <!-- Consumidores -->
      <div class="tab-pane fade show active" id="consumidores" role="tabpanel" aria-labelledby="consumidores-tab">
        <div class="text-center mb-25">
          <h2 class="mb-5">Preguntas Frecuentes para Clientes</h2>
          <p class="text-muted">Todo lo que necesitas saber sobre nuestras telas y servicios</p>
        </div>

        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="accordion" id="accordionConsumidores">
              <!-- 1 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="c1">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#c1c" aria-expanded="true" aria-controls="c1c">
                    ¿Qué es Vestitela?
                  </button>
                </h2>
                <div id="c1c" class="accordion-collapse collapse show" aria-labelledby="c1" data-bs-parent="#accordionConsumidores">
                  <div class="accordion-body">
                    <strong>Vestitela</strong> es tu proveedor confiable de telas y ropa por mayoreo en Panamá. Somos una empresa 100% panameña especializada en la venta de telas de alta calidad a precios competitivos, tanto para clientes individuales como para negocios que requieren compras en volumen.
                  </div>
                </div>
              </div>
              <!-- 2 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="c2">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c2c" aria-expanded="false" aria-controls="c2c">
                    ¿Qué tipos de telas ofrecen?
                  </button>
                </h2>
                <div id="c2c" class="accordion-collapse collapse" aria-labelledby="c2" data-bs-parent="#accordionConsumidores">
                  <div class="accordion-body">
                    Ofrecemos una amplia variedad de telas: <strong>algodón, poliéster, seda, lino, denim, crepé, satén, jersey</strong> y más. Tenemos telas para vestidos, trajes, ropa casual, decoración y usos especializados. Todas nuestras telas son seleccionadas por su durabilidad, suavidad y resistencia al lavado.
                  </div>
                </div>
              </div>
              <!-- 3 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="c3">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c3c" aria-expanded="false" aria-controls="c3c">
                    ¿Cómo puedo comprar telas?
                  </button>
                </h2>
                <div id="c3c" class="accordion-collapse collapse" aria-labelledby="c3" data-bs-parent="#accordionConsumidores">
                  <div class="accordion-body">
                    Puedes comprar nuestras telas de varias formas: <strong>visítanos en nuestra tienda física</strong>, <strong>llámanos por teléfono</strong>, <strong>escríbenos por WhatsApp</strong>, o <strong>envíanos un email</strong>. Te asesoramos personalmente para encontrar la tela perfecta para tu proyecto.
                  </div>
                </div>
              </div>
              <!-- 4 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="c4">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c4c" aria-expanded="false" aria-controls="c4c">
                    ¿Qué métodos de pago aceptan?
                  </button>
                </h2>
                <div id="c4c" class="accordion-collapse collapse" aria-labelledby="c4" data-bs-parent="#accordionConsumidores">
                  <div class="accordion-body">
                    Aceptamos <strong>efectivo, transferencias bancarias, tarjetas de crédito y débito</strong> (Visa, MasterCard), y <strong>pagos móviles</strong>. Para compras por mayoreo, también ofrecemos <strong>crédito comercial</strong> con condiciones especiales.
                  </div>
                </div>
              </div>
              <!-- 5 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="c5">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c5c" aria-expanded="false" aria-controls="c5c">
                    ¿Ofrecen envío a domicilio?
                  </button>
                </h2>
                <div id="c5c" class="accordion-collapse collapse" aria-labelledby="c5" data-bs-parent="#accordionConsumidores">
                  <div class="accordion-body">
                    Sí, ofrecemos <strong>envío a domicilio en toda Panamá</strong>. El costo del envío varía según la zona y el peso. Para compras por mayoreo, el envío puede ser <strong>gratis</strong> dependiendo del monto mínimo. También puedes <strong>recoger en tienda</strong> sin costo adicional.
                  </div>
                </div>
              </div>
              <!-- 6 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="c6">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c6c" aria-expanded="false" aria-controls="c6c">
                    ¿Puedo devolver o cambiar telas?
                  </button>
                </h2>
                <div id="c6c" class="accordion-collapse collapse" aria-labelledby="c6" data-bs-parent="#accordionConsumidores">
                  <div class="accordion-body">
                    Las telas cortadas <strong>no se pueden devolver</strong>. Para telas sin cortar, aceptamos cambios dentro de <strong>7 días</strong> siempre que estén en perfecto estado y con el ticket de compra. <strong>No aceptamos devoluciones de telas por cambio de opinión</strong>.
                  </div>
                </div>
              </div>
              <!-- 7 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="c7">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c7c" aria-expanded="false" aria-controls="c7c">
                    ¿Es seguro comprar en Vestitela?
                  </button>
                </h2>
                <div id="c7c" class="accordion-collapse collapse" aria-labelledby="c7" data-bs-parent="#accordionConsumidores">
                  <div class="accordion-body">
                    <strong>Absolutamente sí</strong>. Somos una empresa establecida en Panamá con más de 15 años de experiencia. Usamos las mejores prácticas de seguridad para proteger tu información personal y financiera. Todos nuestros productos tienen garantía de calidad.
                  </div>
                </div>
              </div>
              <!-- 8 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="c8">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c8c" aria-expanded="false" aria-controls="c8c">
                    ¿Cómo contacto al servicio al cliente?
                  </button>
                </h2>
                <div id="c8c" class="accordion-collapse collapse" aria-labelledby="c8" data-bs-parent="#accordionConsumidores">
                  <div class="accordion-body">
                    Puedes contactarnos de varias formas: <strong>WhatsApp</strong> para respuestas rápidas, <strong>teléfono</strong> en horario de atención, <strong>email</strong> a info@vestitela.com, o <strong>visítanos en tienda</strong>. Nuestro equipo está listo para ayudarte.
                  </div>
                </div>
              </div>
            </div>

            <!-- Controles -->
            <div class="d-flex justify-content-center gap-2 mt-20">
              <button class="btn btn-outline-primary" data-faq-toggle="expand" data-target="#accordionConsumidores">Expandir Todas</button>
              <button class="btn btn-outline-primary" data-faq-toggle="collapse" data-target="#accordionConsumidores">Contraer Todas</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Comercios -->
      <div class="tab-pane fade" id="comercios" role="tabpanel" aria-labelledby="comercios-tab">
        <div class="text-center mb-25">
          <h2 class="mb-5">Preguntas Frecuentes para Mayoreo</h2>
          <p class="text-muted">Información esencial para boutiques, talleres y diseñadores</p>
        </div>

        <div class="row justify-content-center">
          <div class="col-lg-10">
            <div class="accordion" id="accordionComercios">
              <!-- 1 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="b1">
                  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#b1c" aria-expanded="true" aria-controls="b1c">
                    ¿Por qué comprar telas por mayoreo en Vestitela?
                  </button>
                </h2>
                <div id="b1c" class="accordion-collapse collapse show" aria-labelledby="b1" data-bs-parent="#accordionComercios">
                  <div class="accordion-body">
                    Porque ofrecemos <strong>precios mayoristas reales</strong> sin intermediarios, <strong>calidad garantizada</strong> en todas nuestras telas, <strong>entrega confiable</strong> y <strong>servicio personalizado</strong>. Además, tenemos <strong>más de 1000 tipos de telas</strong> para que encuentres exactamente lo que necesitas para tu negocio.
                  </div>
                </div>
              </div>
              <!-- 2 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="b2">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#b2c" aria-expanded="false" aria-controls="b2c">
                    ¿Cuál es el mínimo para compras por mayoreo?
                  </button>
                </h2>
                <div id="b2c" class="accordion-collapse collapse" aria-labelledby="b2" data-bs-parent="#accordionComercios">
                  <div class="accordion-body">
                    Inicia en “Registra tu Negocio” o escríbenos a <strong>comercios@vestitela.com</strong>. Revisamos tu solicitud y te guiamos en los siguientes pasos.
                  </div>
                </div>
              </div>
              <!-- 3 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="b3">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#b3c" aria-expanded="false" aria-controls="b3c">
                    ¿Puedo solicitar muestras antes de comprar?
                  </button>
                </h2>
                <div id="b3c" class="accordion-collapse collapse" aria-labelledby="b3" data-bs-parent="#accordionComercios">
                  <div class="accordion-body">
                    Sí, ofrecemos <strong>muestras gratuitas</strong> para clientes mayoristas. Puedes solicitar hasta <strong>3 muestras</strong> por pedido para evaluar la calidad, textura y color de las telas antes de hacer tu compra final. Las muestras se envían sin costo adicional.
                  </div>
                </div>
              </div>
              <!-- 4 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="b4">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#b4c" aria-expanded="false" aria-controls="b4c">
                    ¿Cuánto tiempo tardan en entregar pedidos por mayoreo?
                  </button>
                </h2>
                <div id="b4c" class="accordion-collapse collapse" aria-labelledby="b4" data-bs-parent="#accordionComercios">
                  <div class="accordion-body">
                    Los pedidos por mayoreo se procesan en <strong>24-48 horas</strong> y se entregan en <strong>2-5 días hábiles</strong> dependiendo de la zona. Para pedidos urgentes, ofrecemos <strong>envío express</strong> con entrega en <strong>24 horas</strong> en la ciudad de Panamá. Siempre te informamos el estado de tu pedido.
                  </div>
                </div>
              </div>
              <!-- 5 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="b5">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#b5c" aria-expanded="false" aria-controls="b5c">
                    ¿Ofrecen crédito comercial para clientes mayoristas?
                  </button>
                </h2>
                <div id="b5c" class="accordion-collapse collapse" aria-labelledby="b5" data-bs-parent="#accordionComercios">
                  <div class="accordion-body">
                    Sí, ofrecemos <strong>crédito comercial</strong> para clientes mayoristas establecidos. Después de 3 compras exitosas, puedes solicitar <strong>crédito a 30 días</strong> con límites que aumentan según tu historial de pagos. Esto te permite mantener inventario sin afectar tu flujo de caja.
                  </div>
                </div>
              </div>
              <!-- 6 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="b6">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#b6c" aria-expanded="false" aria-controls="b6c">
                    ¿Puedo hacer pedidos personalizados de telas?
                  </button>
                </h2>
                <div id="b6c" class="accordion-collapse collapse" aria-labelledby="b6" data-bs-parent="#accordionComercios">
                  <div class="accordion-body">
                    Sí, trabajamos con <strong>fabricantes directos</strong> y podemos hacer <strong>pedidos personalizados</strong> de telas con colores, estampados o composiciones específicas. El tiempo de producción es de <strong>4-6 semanas</strong> y el mínimo es de <strong>100 metros</strong> por diseño. Contáctanos para más detalles.
                  </div>
                </div>
              </div>
              <!-- 7 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="b7">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#b7c" aria-expanded="false" aria-controls="b7c">
                    ¿Recibiré soporte especializado para clientes mayoristas?
                  </button>
                </h2>
                <div id="b7c" class="accordion-collapse collapse" aria-labelledby="b7" data-bs-parent="#accordionComercios">
                  <div class="accordion-body">
                    Sí, nuestros clientes mayoristas tienen <strong>soporte prioritario</strong> con un asesor dedicado. Te atendemos por <strong>WhatsApp, teléfono o email</strong> con respuestas en menos de 2 horas. También ofrecemos <strong>visitas a tu taller</strong> para asesorarte en la selección de telas.
                  </div>
                </div>
              </div>
              <!-- 8 -->
              <div class="accordion-item">
                <h2 class="accordion-header" id="b8">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#b8c" aria-expanded="false" aria-controls="b8c">
                    ¿Puedo hacer pedidos recurrentes con descuentos especiales?
                  </button>
                </h2>
                <div id="b8c" class="accordion-collapse collapse" aria-labelledby="b8" data-bs-parent="#accordionComercios">
                  <div class="accordion-body">
                    Sí, ofrecemos <strong>programas de fidelización</strong> para clientes recurrentes. Con pedidos mensuales obtienes <strong>descuentos adicionales del 5-15%</strong>, <strong>envío gratis</strong> y <strong>acceso prioritario</strong> a nuevas colecciones. También puedes programar <strong>entregas automáticas</strong> según tus necesidades.
                  </div>
                </div>
              </div>
            </div>

            <!-- Controles -->
            <div class="d-flex justify-content-center gap-2 mt-20">
              <button class="btn btn-outline-primary" data-faq-toggle="expand" data-target="#accordionComercios">Expandir Todas</button>
              <button class="btn btn-outline-primary" data-faq-toggle="collapse" data-target="#accordionComercios">Contraer Todas</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ¿Aún tienes preguntas? -->
    <div class="mt-60 mb-20 text-center">
      <h2 class="mb-10">¿Aún tienes preguntas?</h2>
      <p class="text-muted mb-20">Si no encontraste la respuesta que buscabas, nuestro equipo especializado está listo para ayudarte</p>
      <div class="d-flex justify-content-center gap-2">
        <a href="contacto.php" class="btn btn-primary">Contactar Soporte</a>
        <a href="https://wa.me/50766723482?text=Hola%20Vestitela,%20tengo%20una%20pregunta" class="btn btn-success" target="_blank">WhatsApp</a>
        <a href="mailto:info@vestitela.com" class="btn btn-outline-primary">Enviar Email</a>
      </div>
    </div>

    <!-- Enlaces útiles -->
    <div class="mt-40">
      <div class="text-center mb-25">
        <h2>Enlaces Útiles</h2>
      </div>
      <div class="row g-3 justify-content-center">
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Catálogo de Telas</h5>
              <p class="text-muted">Explora nuestra amplia variedad de telas disponibles</p>
              <a href="index.php" class="btn btn-outline-primary btn-sm">Ver Catálogo</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Política de Devoluciones</h5>
              <p class="text-muted">Conoce nuestras políticas de cambio y devolución</p>
              <a href="politica-devoluciones.php" class="btn btn-outline-primary btn-sm">Leer Más</a>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card h-100 shadow-sm">
            <div class="card-body">
              <h5 class="card-title">Sobre Nosotros</h5>
              <p class="text-muted">Conoce más sobre Vestitela y nuestro compromiso</p>
              <a href="sobre-nosotros.php" class="btn btn-outline-primary btn-sm">Leer Más</a>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- JS mínimo para Expandir/Contraer todas usando Bootstrap 5 -->
<script>
  (function () {
    function setAll(targetSel, action) {
      document.querySelectorAll(targetSel + ' .accordion-collapse').forEach(function(el){
        var c = new bootstrap.Collapse(el, { toggle: false });
        action === 'show' ? c.show() : c.hide();
      });
    }
    document.querySelectorAll('[data-faq-toggle]').forEach(function(btn){
      btn.addEventListener('click', function(){
        var target = btn.getAttribute('data-target');
        var mode = btn.getAttribute('data-faq-toggle');
        setAll(target, mode === 'expand' ? 'show' : 'hide');
      });
    });
  })();
</script>


    </main>


    <!-- Incluir el footer -->
    <?php include 'footer.php'; ?>

    <!-- Incluir el foot con los scripts -->
    <?php include 'foot.php'; ?>
</body>
</html>
