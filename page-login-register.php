<?php
// Incluir helper de sesiones
require_once __DIR__ . '/../../includes/session_helper.php';

// Iniciar sesión de forma segura
iniciarSesionSegura();

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    header('Location: ' . strtok($_SERVER["REQUEST_URI"], '?'));
    exit;
}
$lang = $_SESSION['lang'] ?? 'es';
$texts = require __DIR__ . '/lang/' . $lang . '.php';

// Inicializar controlador de autenticación simplificado
require_once __DIR__ . '/../../controllers/loginController_simple.php';
$pdo = getConnection();
$loginController = new LoginControllerSimple($pdo);

// Procesar login si se envía por POST
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login') {
        $email = $_POST['email'] ?? '';
        $clave = $_POST['clave'] ?? '';
        
        // DEBUG: Mostrar información del login
        error_log("DEBUG: Intentando login para email: " . $email);
        
        $resultado = $loginController->procesarLogin($email, $clave);
        
        // DEBUG: Mostrar resultado del login
        error_log("DEBUG: Resultado del login: " . json_encode($resultado));
        
        if ($resultado['success']) {
            // DEBUG: Mostrar redirección
            error_log("DEBUG: Login exitoso, redirigiendo a: " . $resultado['redirect']);
            
            // Login exitoso, redirigir
            header("Location: " . $resultado['redirect']);
            exit;
        } else {
            $error = $resultado['message'];
            error_log("DEBUG: Error en login: " . $error);
        }
    }
}

// Si ya está autenticado, redirigir al dashboard correspondiente
if ($loginController->estaAutenticado()) {
    $loginController->redirigirSegunRol();
}

// Obtener mensajes de error si existen
$error = $error ?: ($_GET['error'] ?? '');
$success = $_GET['success'] ?? '';

// Obtener mensaje de logout exitoso
$logoutSuccess = $_GET['logout'] ?? '';
?>

<!DOCTYPE html>
<html class="no-js" lang="<?= $lang ?>">

<head>
    <meta charset="utf-8">
    <title>GovilV2 - Iniciar Sesión</title>
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="GovilV2 - Tu Marketplace de Confianza. Inicia sesión para acceder a las mejores ofertas">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta property="og:title" content="GovilV2 - Iniciar Sesión">
    <meta property="og:type" content="website">
    <meta property="og:url" content="">
    <meta property="og:image" content="">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="assets/imgs/theme/favicon.svg">
    <!-- Template CSS -->
    <link rel="stylesheet" href="assets/css/main.css?v=3.4">
</head>

<body>
    <?php include 'header.php'; ?>
    
    <main class="main">
        <div class="page-header breadcrumb-wrap">
            <div class="container">
                <div class="breadcrumb">
                    <a href="index.php" rel="nofollow">Inicio</a>
                    <span></span> Páginas
                    <span></span> Iniciar Sesión
                </div>
            </div>
        </div>
        
        <section class="pt-150 pb-150">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-8 col-sm-12">
                        <div class="login_wrap widget-taber-content p-30 background-white border-radius-10">
                            <div class="padding_eight_all bg-white">
                                <div class="heading_s1 text-center">
                                    <h3 class="mb-30">
                                        <?php if (isset($_GET['redirect']) && $_GET['redirect'] === 'admin'): ?>
                                            <i class="fas fa-shield-alt text-primary me-2"></i>
                                            Acceso Administrativo
                                        <?php else: ?>
                                            <?= $texts['login'] ?>
                                        <?php endif; ?>
                                    </h3>
                                </div>
                                
                                <?php if (isset($_GET['redirect']) && $_GET['redirect'] === 'admin'): ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Panel Administrativo:</strong> Ingresa con tus credenciales de administrador para acceder al panel de control.
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($error): ?>
                                    <div class="alert alert-danger">
                                        <?= htmlspecialchars($error) ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($logoutSuccess === 'success'): ?>
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Sesión cerrada exitosamente. ¡Hasta pronto!
                                    </div>
                                <?php endif; ?>
                                
                                <form method="post" action="">
                                    <input type="hidden" name="action" value="login">
                                    <div class="form-group">
                                        <input type="email" required="" name="email" placeholder="<?= $texts['email'] ?>">
                                    </div>
                                    <div class="form-group">
                                        <input required="" type="password" name="clave" placeholder="<?= $texts['password'] ?>">
                                    </div>
                                    <div class="login_footer form-group">
                                        <div class="chek-form">
                                            <div class="custome-checkbox">
                                                <input class="form-check-input" type="checkbox" name="remember" id="exampleCheckbox1" value="1">
                                                <label class="form-check-label" for="exampleCheckbox1"><span><?= $texts['remember_me'] ?></span></label>
                                            </div>
                                        </div>
                                        <a class="text-muted" href="#"><?= $texts['forgot_password'] ?></a>
                                    </div>
                                    <div class="form-group">
                                        <button type="submit" class="btn btn-fill-out btn-block hover-up" name="login"><?= $texts['login'] ?></button>
                                    </div>
                                </form>
                                
                                <div class="text-muted text-center">¿No tienes cuenta? <a href="#">Regístrate aquí</a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'footer.php'; ?>
    
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="text-center">
                    <h5 class="mb-5"><?= $texts['now_loading'] ?></h5>
                    <div class="loader">
                        <div class="bar bar1"></div>
                        <div class="bar bar2"></div>
                        <div class="bar bar3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Vendor JS-->
    <script src="assets/js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="assets/js/vendor/jquery-3.6.0.min.js"></script>
    <script src="assets/js/vendor/jquery-migrate-3.3.0.min.js"></script>
    <script src="assets/js/vendor/bootstrap.bundle.min.js"></script>
    <script src="assets/js/plugins/slick.js"></script>
    <script src="assets/js/plugins/jquery.syotimer.min.js"></script>
    <script src="assets/js/plugins/wow.js"></script>
    <script src="assets/js/plugins/jquery-ui.js"></script>
    <script src="assets/js/plugins/perfect-scrollbar.js"></script>
    <script src="assets/js/plugins/magnific-popup.js"></script>
    <script src="assets/js/plugins/select2.min.js"></script>
    <script src="assets/js/plugins/waypoints.js"></script>
    <script src="assets/js/plugins/counterup.js"></script>
    <script src="assets/js/plugins/jquery.countdown.min.js"></script>
    <script src="assets/js/plugins/images-loaded.js"></script>
    <script src="assets/js/plugins/isotope.js"></script>
    <script src="assets/js/plugins/scrollup.js"></script>
    <script src="assets/js/plugins/jquery.vticker-min.js"></script>
    <script src="assets/js/plugins/jquery.theia.sticky.js"></script>
    <!-- Template  JS -->
    <script src="./assets/js/main.js?v=3.4"></script>
</body>

</html>