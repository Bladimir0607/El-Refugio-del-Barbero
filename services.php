<?php

include "connect.php";
include "Includes/templates/header.php";
include "Includes/templates/navbar.php";

?>

<!-- SERVICES SECTION -->

<section class="services_section" id="services">
    <div class="container">
        <div class="section_heading">
            <h3>Servicios de Calidad</h3>
            <h2>Nuestros Servicios Premium</h2>
            <div class="heading-line"></div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6 padd_col_res">
                <div class="service_box">
                    <i class="bs bs-scissors-1"></i>
                    <h3>Cortes de Cabello</h3>
                    <p>Estilos modernos y clásicos adaptados a tu rostro y personalidad</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 padd_col_res">
                <div class="service_box">
                    <i class="bs bs-razor-2"></i>
                    <h3>Arreglo de Barba</h3>
                    <p>Diseños personalizados y cuidados especializados para tu barba</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 padd_col_res">
                <div class="service_box">
                    <i class="bs bs-brush"></i>
                    <h3>Afeitado Clásico</h3>
                    <p>La tradición del afeitado con navaja y productos premium para tu piel</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 padd_col_res">
                <div class="service_box">
                    <i class="bs bs-hairbrush-1"></i>
                    <h3>Tratamientos Faciales</h3>
                    <p>Mascarillas y cuidados especializados para rejuvenecer tu piel</p>
                </div>
            </div>
            <div class="col-12" style="text-align: center; margin-top: 30px;"> 
                <a href="princing.php" class="default_btn" style="display:inline-block;">
                    Ver Precios y Servicios
                </a>
            </div>
            </div>
    </div>
</section>

<!-- FOOTER  -->
<?php include "./Includes/templates/footer.php"; ?>