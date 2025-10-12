<?php

include "connect.php";
include "Includes/templates/header.php";
include "Includes/templates/navbar.php";

?>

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
                    
                    <p style="color: #777; margin-top: 20px; text-align: justify;">
                        La <strong>noble profesión</strong> del barbero tiene raíces que se extienden a más de 5,000 años, siendo los antiguos egipcios y mesopotámicos algunos de sus primeros practicantes. 
                        Históricamente, el barbero fue una figura clave en la comunidad. En la Edad Media, esta práctica alcanzó su máxima relevancia cuando los barberos se transformaron en <strong>cirujanos-barberos</strong> 
                        que realizaban procedimientos médicos, una tradición que se inmortalizó en el poste de barbero con sus franjas rojas y blancas.
                    </p>
                    
                    <p style="color: #777; text-align: justify;">
                        En un esfuerzo por mantener viva esta rica tradición de excelencia y servicio a la comunidad, <strong>El Refugio del Barbero</strong>  fue fundado con dedicación en el año 1995 por nuestro fundador <strong>Bladimir Ventura</strong>. 
                        Desde ese momento, hemos fusionado las técnicas históricas de afeitado clásico y corte preciso con las tendencias modernas, ofreciendo no solo un servicio, sino una experiencia de legado y estilo para el hombre de hoy.
                    </p>
                    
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

<!-- FOOTER  -->
<?php include "./Includes/templates/footer.php"; ?>