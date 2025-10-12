<?php
// 🔒 Evita que se ejecute directamente desde el navegador
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    exit('Acceso no autorizado.');
}
?>

<!-- NAVBAR -->
<header id="header" class="header-section">
    <div class="container">
        <nav class="navbar">
            <a href="index.php" class="navbar-brand">
                <img src="Design/images/barbershop_logo.png" alt="Barbershop Logo">
            </a>

            <div class="d-flex menu-wrap align-items-center main-menu-container">
                <div class="mainmenu" id="mainmenu">
                    <ul class="nav">
                        <li><a href="index.php">Inicio</a></li>
                        <li><a href="about.php">Nosotros</a></li>
                        <li><a href="services.php">Servicios</a></li>
                        <li><a href="gallery.php">Galería</a></li>
                        <li><a href="team.php">Equipo</a></li>
                        <li><a href="princing.php">Precios</a></li>
                        <li><a href="contact.php">Contáctanos</a></li>
                    </ul>
                </div>
                <div class="header-btn" style="margin-left:10px">
                    <a href="appointment.php" class="menu-btn">Reservar una Cita</a>
                </div>
            </div>

            <a class="mob-menu-toggle">
                <i class="fa fa-bars"></i>
            </a>
        </nav>
    </div>
</header>

<div class="header-height" style="height: 80px;"></div>

<!-- MENU MÓVIL -->
<div id="menu_mobile" class="menu-mobile-menu-container">
    <ul class="mob-menu-top">
        <li class="menu-header"><a href="#">MENU</a></li>
        <li style="display: inline-block;">
            <a class="mob-close-toggle" style="cursor: pointer; width: 75px;">
                <i class="fas fa-times" style="color: white;"></i>
            </a>
        </li>
    </ul>

    <div class="menu-tab-div">
        <ul id="mobile-menu" class="menu">
            <li><a href="index.php" class="a-mob-menu">Inicio</a></li>
            <li><a href="about.php" class="a-mob-menu">Nosotros</a></li>
            <li><a href="services.php" class="a-mob-menu">Servicios</a></li>
            <li><a href="appointment.php" class="a-mob-menu">Reserva tu Cita</a></li>
            <li><a href="gallery.php" class="a-mob-menu">Galería</a></li>
            <li><a href="team.php" class="a-mob-menu">Equipo</a></li>
            <li><a href="princing.php" class="a-mob-menu">Precios</a></li>
            <li><a href="contact.php" class="a-mob-menu">Contáctanos</a></li>
        </ul>
    </div>
</div>
