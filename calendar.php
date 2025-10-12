<?php
include "connect.php";

if(isset($_POST['selected_employee']) && isset($_POST['selected_services']))
{
    $desired_services = $_POST['selected_services'];
    $selected_employee = (int)$_POST['selected_employee'];

    if($selected_employee <= 0) {
        echo '<p style="color: red;">❌ Selecciona un barbero válido para ver la disponibilidad.</p>';
        exit;
    }

    ?>
    <style>
        .calendar_tab { background: white; margin-top: 5px; width: 100%; position: relative; box-shadow: rgba(60, 66, 87, 0.04) 0px 0px 5px 0px, rgba(0, 0, 0, 0.04) 0px 0px 10px 0px; overflow: hidden; border-radius: 4px; }
        .appointment_day { width: 15%; text-align: center; display: flex; color: rgb(151, 151, 151); font-weight: 700; align-items: center; justify-content: center; font-size: 14px; line-height: 1.5; }
        .appointments_days { border-top-left-radius: 4px; border-top-right-radius: 4px; display: flex; height: 60px; justify-content: space-between; padding: 10px; border-bottom: 1px solid rgb(229, 229, 229); }
        .available_booking_hours { display: flex; justify-content: space-between; padding: 10px; border-radius: 4px; }
        .available_booking_hour { font-size: 14px; padding-top: 25px; line-height: 1.3; cursor: pointer; }
        .available_booking_hour:hover { font-weight: 700; }
        input[type="radio"] { display: none; }
        input[type="radio"]:checked + label { font-weight: 700; }
        .available_booking_hours_colum { width: 15%; text-align: center; }
    </style>

    <div class="calendar_slots" style="min-width: 600px;">
        <div class="appointments_days">
            <?php
                $appointment_date = date('Y-m-d');
                for($i = 0; $i < 10; $i++)
                {
                    $appointment_date = date('Y-m-d', strtotime($appointment_date . ' +1 day'));
                    echo "<div class='appointment_day'>";
                    echo date('D', strtotime($appointment_date)) . "<br>" . date('d', strtotime($appointment_date)) . " " . date('M', strtotime($appointment_date));
                    echo "</div>";
                }
            ?>
        </div>

        <div class="available_booking_hours">
            <?php
                // Calcular duración total de servicios seleccionados
                $sum_duration = 0;
                foreach($desired_services as $service)
                {
                    $stmtService = $con->prepare("SELECT service_duration FROM services WHERE service_id = ?");
                    $stmtService->execute([$service]);
                    $rowS = $stmtService->fetch();
                    $sum_duration += intval($rowS['service_duration']);
                }

                $open_time = date('H:i', mktime(9,0,0));
                $close_time = date('H:i', mktime(22,0,0));

                $appointment_date = date('Y-m-d');
                for($i = 0; $i < 10; $i++)
                {
                    $appointment_date = date('Y-m-d', strtotime($appointment_date . ' +1 day'));
                    echo "<div class='available_booking_hours_colum'>";

                    $start = $open_time;
                    $secs = strtotime("00:00:00") + $sum_duration*60;
                    $result = date("H:i", strtotime($start) + $secs);

                    $day_id = date('w', strtotime($appointment_date));

                    while($start >= $open_time && $result <= $close_time)
                    {
                        // Verificar disponibilidad del barbero
                        $stmt_emp = $con->prepare("
                            SELECT employee_id
                            FROM employees_schedule
                            WHERE employee_id = ?
                              AND day_id = ?
                              AND ? BETWEEN from_hour AND to_hour
                              AND ? BETWEEN from_hour AND to_hour
                        ");
                        $stmt_emp->execute([$selected_employee, $day_id, $start, $result]);

                        if($stmt_emp->rowCount() != 0)
                        {
                            // Verificar si hay citas existentes
                            $stmt_app = $con->prepare("
                                SELECT * FROM appointments
                                WHERE DATE(start_time) = ?
                                  AND employee_id = ?
                                  AND canceled = 0
                                  AND (
                                    TIME(start_time) BETWEEN ? AND ?
                                    OR TIME(end_time_expected) BETWEEN ? AND ?
                                  )
                            ");
                            $stmt_app->execute([$appointment_date, $selected_employee, $start, $result, $start, $result]);

                            if($stmt_app->rowCount() == 0)
                            {
                                ?>
                                <input type="radio" id="<?php echo $appointment_date." ".$start; ?>" name="appointment_time" value="<?php echo $start; ?>">
                                <label class="available_booking_hour" for="<?php echo $appointment_date." ".$start; ?>"><?php echo $start; ?></label>
                                <?php
                            }
                        }

                        // Avanzar 15 minutos
                        $start = date('H:i', strtotime("+15 minutes", strtotime($start)));
                        $result = date('H:i', strtotime($start) + $sum_duration*60);
                    }

                    echo "</div>";
                }
            ?>
        </div>
    </div>
    <?php
} else {
    echo '<p style="color: red;">❌ Selecciona un barbero y un servicio para ver la disponibilidad.</p>';
}
?>
