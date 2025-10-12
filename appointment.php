<?php

// ======================================================================
//  CONTROL DE INCLUSIÓN DE PLANTILLAS (para evitar error AJAX)
// ======================================================================
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// PHP INCLUDES
include "connect.php";

if (!$isAjax) {
    include "Includes/templates/header.php";
    include "Includes/templates/navbar.php";
}

$selected_service_id = isset($_GET['service_id']) ? (int)$_GET['service_id'] : 0;

// =========================================================================
// 1. LÓGICA DE ENVÍO Y GUARDADO EN BASE DE DATOS (Manejado por AJAX)
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['client_name'])) 
{
    $client_name = filter_var($_POST['client_name'], FILTER_SANITIZE_SPECIAL_CHARS);
    $client_email = filter_var($_POST['client_email'], FILTER_SANITIZE_EMAIL);
    $client_phone = filter_var($_POST['client_phone'], FILTER_SANITIZE_SPECIAL_CHARS);
    
    $employee_id = isset($_POST['selected_employee']) ? (int)$_POST['selected_employee'] : 0;
    $service_id = isset($_POST['selected_services']) ? (int)$_POST['selected_services'] : 0; 
    $appointment_date = $_POST['appointment_date'] ?? null;
    $appointment_time = $_POST['appointment_time'] ?? null;
    $full_appointment_time = trim($appointment_date . ' ' . $appointment_time);

    $response = ['status' => 'error', 'message' => ''];

    // VALIDACIÓN
    if (empty($client_name) || empty($client_email) || empty($client_phone) || empty($appointment_date) || empty($appointment_time) || $employee_id <= 0 || $service_id <= 0) {
        $response['message'] = 'Error de validación: Por favor, llena todos los campos, selecciona una fecha y hora, y elige un barbero.';
    } 
    else {
        try {
            // Obtener duración del servicio
            $stmtService = $con->prepare("SELECT service_duration FROM services WHERE service_id = ?");
            $stmtService->execute([$service_id]);
            $service = $stmtService->fetch(PDO::FETCH_ASSOC);
            $duration_minutes = $service ? (int)$service['service_duration'] : 30; // default 30 min si no hay duración

            $end_time_expected = date('Y-m-d H:i:s', strtotime("+{$duration_minutes} minutes", strtotime($full_appointment_time)));

            // Guardar cita
            $stmt = $con->prepare("INSERT INTO appointments 
                (client_name, client_email, client_phone, employee_id, date_created, start_time, end_time_expected, status, canceled) 
                VALUES (?, ?, ?, ?, NOW(), ?, ?, 'scheduled', 0)");

            $stmt->execute([
                $client_name,
                $client_email,
                $client_phone,
                $employee_id,
                $full_appointment_time,
                $end_time_expected
            ]);

            $response['status'] = 'success';
            $response['message'] = '✅ ¡Cita Enviada Exitosamente! La información ha sido guardada.';
            
        } catch (PDOException $e) {
            $response['message'] = '❌ Error de Base de Datos: ' . $e->getMessage();
        }
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response);
    exit;
}

// =========================================================================
// 2. VALIDACIÓN Y OBTENCIÓN DE DATOS DEL SERVICIO
// =========================================================================
if ($selected_service_id == 0) {
    echo "<div class='container' style='text-align: center; margin-top: 50px;'><h2 style='color: red;'>Error: Por favor, selecciona un servicio primero.</h2><a href='princing.php' class='default_btn'>Ver Precios</a></div>";
    include "Includes/templates/footer.php";
    exit;
}

$stmt = $con->prepare("SELECT service_name, service_price FROM services WHERE service_id = ?");
$stmt->execute([$selected_service_id]);
$service_details = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!-- ======== ESTILO CORREGIDO ======== -->
<style>
.book_section .form-control,
.book_section .select2-container--default .select2-selection--single {
    color: #333 !important; 
    background-color: #ffffff !important; 
    border: 1px solid #ccc !important;
}
.select2-container--default .select2-results__option {
    color: #333 !important; 
    background-color: #fff !important; 
}
.book_section h4, .book_section h2 {
    color: white !important;
}
.book_section label.available_booking_hour {
    color: #fff; 
}

/* Ajuste para que el texto del select se vea dentro del cuadro */
.select2-container--bootstrap4 .select2-selection--single {
    height: 45px;
    line-height: 45px;
}
.select2-container--bootstrap4 .select2-selection__rendered {
    line-height: 45px;
}
</style>

<section class="book_section" id="booking">
    <div class="book_bg"></div>
    <div class="map_pattern"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-md-6">
                <form action="appointment.php?service_id=<?php echo $selected_service_id; ?>" method="post" id="appointment_form" class="form-horizontal appointment_form">
                    <div class="book_content">
                        <h2 style="color: white;">Reserva tu Cita</h2>
                        <?php if ($service_details): ?>
                            <h4 style="color: #ffc107;">Servicio Seleccionado: <?php echo htmlspecialchars($service_details['service_name']); ?> ($<?php echo htmlspecialchars($service_details['service_price']); ?>)</h4>
                        <?php endif; ?> 
                        <p style="color: #faf9f9ff; text-align: justify;">Elige tu barbero, selecciona la hora y completa tus datos para confirmar.</p>
                    </div>

                    <input type="hidden" name="selected_services" id="selected_services" value="<?php echo $selected_service_id; ?>">

                    <div class="form-group row">
                        <div class="col-md-12 padding-10">
                            <?php
                                $stmt = $con->prepare("SELECT employee_id, first_name, last_name FROM employees");
                                $stmt->execute();
                                $employees = $stmt->fetchAll();
                            ?>
                            <select 
                                class="form-control select2-single" 
                                name="selected_employee" 
                                id="selected_employee" 
                                data-placeholder="&#9986; Selecciona tu Barbero/a" 
                                required
                            >
                                <option value="" disabled selected>Selecciona tu Barbero/a</option>
                                <?php foreach($employees as $employee): ?>
                                    <option value="<?= $employee['employee_id'] ?>"><?= ucwords($employee['first_name'].' '.$employee['last_name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div id="date-time-slot" style="margin-bottom: 25px;">
                        <p style="color: #ccc; margin-top: 15px;">Selecciona un barbero para ver la disponibilidad.</p>
                    </div>

                    <div class="form-group row" style="margin-top: 20px;">
                        <div class="col-md-12 padding-10">
                            <h4 style="color: white; margin-bottom: 10px;">Datos del Cliente</h4>
                        </div>
                        <div class="col-md-12 padding-10">
                            <input type="text" name="client_name" class="form-control" placeholder="Nombre Completo (Requerido)" required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="col-md-6 padding-10">
                            <input type="email" name="client_email" class="form-control" placeholder="Correo Electrónico (Requerido)" required>
                        </div>
                        <div class="col-md-6 padding-10">
                            <input type="text" name="client_phone" class="form-control" placeholder="Teléfono (Requerido)" required>
                        </div>
                    </div>

                    <button id="app_submit" class="default_btn" type="button" style="margin-top: 15px;">Enviar Cita</button>
                </form>
            </div>
        </div>
    </div>
</section>

<?php 
if (!$isAjax) {
    include "Includes/templates/footer.php"; 
}
?>

<script>
$(document).ready(function() {
    $('.select2-single').select2({
        theme: 'bootstrap4',
        placeholder: $('#selected_employee').data('placeholder'),
        allowClear: false,
        minimumResultsForSearch: Infinity,
        dropdownParent: $('#appointment_form')
    }).on('change', loadBookingSlots);

    $('#app_submit').on('click', function() {
        var form = $('#appointment_form');
        if (!form[0].checkValidity()) {
            form[0].reportValidity();
            return;
        }

        var formData = form.serialize();
        var formAction = form.attr('action');
        var originalText = $('#app_submit').text();

        $('#app_submit').text('Enviando...').prop('disabled', true);

        $.ajax({
            url: formAction,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                alert(response.message);
                if (response.status === 'success') {
                    window.location.reload();
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error - Status:", status, error);
                console.error("AJAX Error - Response Text:", xhr.responseText);
                alert('❌ Error de conexión o del servidor. Revisa la consola (F12).');
            },
            complete: function() {
                $('#app_submit').text(originalText).prop('disabled', false);
            }
        });
    });

    function loadBookingSlots() {
        var selectedServices = $('#selected_services').val();
        var selectedEmployee = $('#selected_employee').val();

        if (selectedServices && selectedEmployee > 0) {
            $.ajax({
                url: 'calendar.php',
                type: 'POST',
                data: { selected_services: [selectedServices], selected_employee: selectedEmployee },
                beforeSend: function() {
                    $('#date-time-slot').html('<p style="color: #ccc;">Cargando disponibilidad...</p>');
                },
                success: function(data) {
                    $('#date-time-slot').html(data);
                },
                error: function(xhr, status, error) {
                    $('#date-time-slot').html('<p style="color: red;">Error: No se pudo cargar la disponibilidad.</p>');
                    console.error("AJAX Error:", status, error, xhr.responseText);
                }
            });
        } else {
            $('#date-time-slot').html('<p style="color: #ccc;">Selecciona un barbero para ver la disponibilidad.</p>');
        }
    }
});
</script>
