<!-- PHP INCLUDES -->

<?php

include "connect.php";
include "Includes/templates/header.php";
include "Includes/templates/navbar.php";

?>

<!-- HOME SECTION -->

<section class="home-section" id="home-section">
    <div class="home-section-content">
        <div id="home-section-carousel" class="carousel slide" data-ride="carousel">
            <ol class="carousel-indicators">
                <li data-target="#home-section-carousel" data-slide-to="0" class="active"></li>
                <li data-target="#home-section-carousel" data-slide-to="1"></li>
                <li data-target="#home-section-carousel" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                <!-- FIRST SLIDE -->
                <div class="carousel-item active">
                    <img class="d-block w-100" src="Design/images/barbershop_image_1.jpg" alt="First slide">
                    <div class="carousel-caption d-md-block">
                        <h3>Estilo y Tradición en Cada Corte</h3>
                        <p>
                            El Refugio del Barbero: donde el arte se encuentra con la tradición
                            <br>
                            Disfruta de una experiencia única en un ambiente acogedor.
                        </p>
                    </div>
                </div>
                <!-- SECOND SLIDE -->
                <div class="carousel-item">
                    <img class="d-block w-100" src="Design/images/barbershop_image_2.jpg" alt="Second slide">
                    <div class="carousel-caption d-md-block">
                        <h3>Expertos en Barbas y Cortes Clásicos</h3>
                        <p>
                            Tradición y modernidad se fusionan en nuestros servicios
                            <br>
                        </p>
                    </div>
                </div>
                <!-- THIRD SLIDE -->
                <div class="carousel-item">
                    <img class="d-block w-100" src="Design/images/barbershop_image_3.jpg" alt="Third slide">
                    <div class="carousel-caption d-md-block">
                        <h3>Tu Lugar de Confianza Desde 1995</h3>
                        <p>
                            Más de 25 años ofreciendo el mejor servicio de barbería
                            <br>
                            Calidad y atención personalizada garantizada.
                        </p>
                    </div>
                </div>
            </div>
            <!-- PREVIOUS & NEXT -->
            <a class="carousel-control-prev" href="#home-section-carousel" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previo</span>
            </a>
            <a class="carousel-control-next" href="#home-section-carousel" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Siguiente</span>
            </a>
        </div>
    </div>
</section>



<!-- ABOUT SECTION -->

<section id="about" class="about_section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="about_content" style="text-align: center;">
                    <h3>Nuestra Pasión por el Detalle</h3>
                    <h2>El Refugio del Barbero <br>Desde 1995</h2>
                    <img src="Design/images/about-logo.png" alt="logo">
                    <p style="color: #777; text-align: justify;">
                        En <strong>El Refugio del Barbero</strong>, nos especializamos en crear looks que reflejen tu personalidad. 
                        Nuestro equipo analiza tus facciones para recomendarte el estilo perfecto, siempre respetando 
                        tus preferencias y gustos personales.
                    </p>
                    <a href="about.php" class="default_btn" style="opacity: 1;">Conoce Nuestra Historia</a>
                </div>
            </div>
            <div class="col-md-6  d-none d-md-block">
                <div class="about_img" style="overflow:hidden">
                    <img class="about_img_1" src="Design/images/about-1.jpg" alt="about-1">
                    <img class="about_img_2" src="Design/images/about-2.jpg" alt="about-2">
                    <img class="about_img_3" src="Design/images/about-3.jpg" alt="about-3">
                </div>
            </div>
        </div>
    </div>
</section>


<!-- BOOKING SECTION -->

<section class="book_section" id="booking">
    <div class="book_bg"></div>
    <div class="map_pattern"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <form action="appointment.php" method="post" id="appointment_form" class="form-horizontal appointment_form">
                    <div class="book_content">
                        <h2 style="color: white;">¡Bienvenido! Selecciona tu Experiencia</h2>
                        <p style="color: #999; text-align: justify;">
                             Para poder reservar tu cita, es necesario que elijas primero el servicio que deseas.
                        </p>
                    </div>
                    <!-- SUBMIT BUTTON -->

                    <a href="services.php" class="default_btn" style="display: inline-block; padding: 12px 30px; font-size: 16px;">
                        Ver Nuestros Servicios
                    </a>
                </form>
            </div>
        </div>
    </div>
</section>


<!-- WIDGET SECTION / FOOTER -->

<section class="widget_section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="footer_widget">
                    <img src="Design/images/barbershop_logo.png" alt="Brand">
                    <p>
                        El Refugio del Barbero: donde la tradición barberil se encuentra con 
                        la excelencia en el servicio y el ambiente de calidad que te mereces.
                    </p>
                    
                    <ul class="widget_social" style="margin-top: 20px;">
                        <li><a href="#" data-toggle="tooltip" title="Facebook"><i class="fab fa-facebook-f fa-2x"></i></a></li>
                        <li><a href="#" data-toggle="tooltip" title="Instagram"><i class="fab fa-instagram fa-2x"></i></a></li>
                        <li><a href="#" data-toggle="tooltip" title="WhatsApp"><i class="fab fa-whatsapp fa-2x"></i></a></li>
                        <li><a href="#" data-toggle="tooltip" title="Twitter"><i class="fab fa-twitter fa-2x"></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer_widget">
                    <h3>Ven a Visitarnos</h3>
                    <p>
                        Avenida Mexico #123, Santo Domingo, Republica Domicana
                    </p>
                    <p>
                        Email:<strong>elrefugiodelbarbero@gmail.com</strong>
                        <br>
                        Telefono:<strong>+1 809 555 1234</strong> </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer_widget">
                    <h3>
                        Horario de Atención
                    </h3>
                    <ul class="opening_time">
                        <li>Lunes - Viernes: 9:00 AM - 8:00 PM</li>
                        <li>Sábados: 9:00 AM - 6:00 PM</li>
                        <li>Domingos: 10:00 AM - 4:00 PM</li>
                        <li>Festivos: Horario especial</li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="footer_widget">
                    <h3>Mantente Informado</h3>
                    <div class="subscribe_form">
                        <form action="#" class="subscribe_form" novalidate="true">
                            <input type="email" name="EMAIL" id="subs-email" class="form_input" placeholder="Ingresa tu correo...">
                            <button type="submit" class="submit">Suscribirme</button>
                            <div class="clearfix"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        // ... función loadBookingSlots() ...
        $('#selected_services').on('change', loadBookingSlots);
        $('#selected_employee').on('change', loadBookingSlots);
    });
</script>

<!-- FOOTER  -->
<?php include "./Includes/templates/footer.php"; ?>