<?php require_once 'includes/header_includes.php'; ?>
    <header class="header-area header-style-1 header-height-2">
        <div class="header-top header-top-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-4 col-lg-6">
                        <div class="header-info">
                            <ul>
                                <li><i class="fi-rs-smartphone"></i> <a href="#"><?= obtenerTelefonoPrincipal() ?></a></li>
                                <li><i class="fi-rs-marker"></i><a  href="page-contact.html"><?= obtenerConfiguracion('direccion_principal', 'Panamá, Panamá') ?></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-8 col-lg-6">
                        <div class="text-center">
                            <div id="news-flash" class="d-inline-block">
                                <ul>
                                    <li>🎨 <strong>Telas de Calidad Premium</strong> - Hasta 40% de descuento en toda nuestra colección de telas para confección y decoración <a href="index.php">Ver ofertas</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="header-middle header-middle-ptb-1 d-none d-lg-block">
            <div class="container">
                <div class="header-wrap">
                    <div class="logo logo-width-1">
                        <a href="index.html"><img src="assets/imgs/theme/logo.png" alt="logo"></a>
                    </div>
                    <div class="header-right">
                        <div class="search-style-2">
                            <form action="#">
                                <select class="select-active">
                                    <option>Todas las categorías</option>
                                    <option>Telas</option>
                                    <option>Ropa</option>
                                </select>
                                <input type="text" placeholder="Search for items...">
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="header-bottom header-bottom-bg-color sticky-bar">
            <div class="container">
                <div class="header-wrap header-space-between position-relative">
                    <div class="logo logo-width-1 d-block d-lg-none">
                        <a href="index.html"><img src="assets/imgs/theme/logo.png" alt="logo"></a>
                    </div>
                                        <div class="header-nav d-none d-lg-flex justify-content-center flex-grow-1">
 
                        <div class="main-menu main-menu-padding-1 main-menu-lh-2 d-none d-lg-block">
                            <nav>
                                <ul class="d-flex justify-content-center">
                                    <li><a class="active" href="index.php">Home <i class="fi-rs-angle"></i></a>
                                        <!--<ul class="dropdown">
                                            <li><a href="index.html">Home 1</a></li>
                                            <li><a href="index-2.html">Home 2</a></li>
                                            <li><a href="index-3.html">Home 3</a></li>
                                            <li><a href="index-4.html">Home 4</a></li>
                                        </ul>-->
                                    </li>
                                    <li>
                                    <a href="sobre-nosotros.php">Sobre Nosotros</a>
                                    </li>
                                    <li><a href="preguntas-frecuentes.php">Preguntas Frecuentes</a></li>
                                    <li><a href="como-funciona.php">Como Funciona</a></li>
                                    <li>
                                        <a href="contacto.php">Contacto</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="hotline d-none d-lg-block">
                        <p><i class="fi-rs-headset"></i><span>Hotline</span> <?= obtenerTelefonoPrincipal() ?> </p>
                    </div>
                    <p class="mobile-promotion">Happy <span class="text-brand">Mother's Day</span>. Big Sale Up to 40%</p>
                    <div class="header-action-right d-block d-lg-none">
                        <div class="header-action-2">
                            <div class="header-action-icon-2 d-block d-lg-none">
                                <div class="burger-icon burger-icon-white">
                                    <span class="burger-icon-top"></span>
                                    <span class="burger-icon-mid"></span>
                                    <span class="burger-icon-bottom"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

