<?php

include "connect.php";
include "Includes/templates/header.php";
include "Includes/templates/navbar.php";

?>

<section class="contact-section" id="contact-us">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 sm-padding">
                <div class="contact-info">
                    <h2>
                        ¿Tienes alguna consulta?
                        <br>¡Escríbenos hoy mismo!
                    </h2>
                    <p>
                        En <strong>El Refugio del Barbero</strong> valoramos cada comentario y pregunta. 
                        Estamos aquí para brindarte la mejor experiencia posible y responder 
                        cualquier inquietud sobre nuestros servicios en **Santo Domingo**.
                    </p>
                    
                    <h3>Ven a Visitarnos:</h3>
                    <p>
                        Avenida Mexico #123 Santo Domingo, República Dominicana
                    </p>
                    
                    <h3>!Contáctanos!</h3>
                    <p>
                        <span style="font-weight: bold">Email:</span>
                        <strong>elrefugiodelbarbero@gmail.com</strong>
                        <br>
                        <span style="font-weight: bold">Teléfono:</span>
                        +1 809 555 1234
                    </p>
                    </div>
            </div>
            <div class="col-lg-6 sm-padding">
                <div class="contact-form">
                    <div id="contact_ajax_form" class="contactForm">
                        <div class="form-group colum-row row">
                            <div class="col-sm-6">
                                <input type="text" id="contact_name" name="name" class="form-control" placeholder="Tu nombre">
                            </div>
                            <div class="col-sm-6">
                                <input type="email" id="contact_email" name="email" class="form-control" placeholder="Correo electrónico">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <input type="text" id="contact_subject" name="subject" class="form-control" placeholder="Asunto de tu mensaje">
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <textarea id="contact_message" name="message" cols="30" rows="5" class="form-control message" placeholder="¿En qué podemos ayudarte?"></textarea>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12">
                                <button id="contact_send" class="default_btn">Enviar Mensaje</button>
                            </div>
                        </div>
                        <img src="Design/images/ajax_loader_gif.gif" id="contact_ajax_loader" style="display: none">
                        <div id="contact_status_message"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<?php

    // Incluir functions.php usando la ruta absoluta para mayor robustez
    include __DIR__ . "/../functions/functions.php"; 
    
    if(isset($_POST['contact_name']) && isset($_POST['contact_email']) && isset($_POST['contact_subject']) && isset($_POST['contact_message']))
    {
        
        $contact_name = test_input($_POST['contact_name']);
        $contact_email  = test_input($_POST['contact_email']);
        $contact_subject = test_input($_POST['contact_subject']);
        $contact_message = test_input($_POST['contact_message']);     

        try
        {
 
            mail("vladimirantonioventura6@gmail.com",$contact_subject,$contact_message);
            echo "<div class='alert alert-success'>";
                echo "¡El mensaje ha sido enviado exitosamente!";
            echo "</div>";
        }
        catch(Exception $ex)
        {
            echo "<div class='alert alert-warning'>";
                echo "Ocurrió un problema al intentar enviar el mensaje, por favor, ¡intenta de nuevo!";
            echo "</div>";
        }

    }

?> 

<?php include "./Includes/templates/footer.php"; ?>