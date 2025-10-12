<?php
// Asegúrate de que estos includes apunten a la ruta correcta de tus archivos.
include __DIR__ . '/connect.php';
include 'Includes/templates/header.php';
include 'Includes/templates/navbar.php';
?>

<section class="princing_section" id="princing">

    <?php
    // 1. Traer todas las categorías
    $stmt = $con->prepare("SELECT * FROM service_categories");
    $stmt->execute();
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="container">
        <div class="section_heading">
            <h3>Calidad que Puedes Permitirte</h3>
            <h2>Nuestras Tarifas</h2>
            <div class="heading-line"></div>
        </div>

        <div class="row">
            <?php
            // Bucle principal para las categorías
            foreach ($categories as $category) {
                            $stmt = $con->prepare("SELECT service_id, service_name, service_description, service_price, service_image, service_duration
                                FROM services 
                                WHERE category_id = ? 
                                ORDER BY service_id ASC");
                            $stmt->execute([$category['category_id']]);
                            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($services) > 0) {
            ?>
                    <div class="col-lg-4 col-md-6 sm-padding">
                        <div class="price_wrap">
                            <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                            <ul class="price_list">
                                <?php
                                // Bucle para listar cada servicio dentro de la categoría
                                foreach ($services as $service) {
                                    
                                    // Formatear la duración (ej: 00:30:00 -> 30 min)
                                    $duration = '';
                                    if (!empty($service['service_duration'])) {
                                        // Separar H:M:S
                                        list($h, $m, $s) = explode(':', $service['service_duration']);
                                        
                                        // Construir el texto de duración
                                        $duration = intval($h) > 0 ? intval($h) . ' hr ' : '';
                                        $duration .= intval($m) > 0 ? intval($m) . ' min' : '';
                                    }
                                ?>
                                    <li>
                                        <?php if (!empty($service['service_image'])): ?>
                                            <img src="<?php echo htmlspecialchars($service['service_image']); ?>" 
                                                 alt="<?php echo htmlspecialchars($service['service_name']); ?>" 
                                                 class="service-image">
                                        <?php endif; ?>

                                        <h4><?php echo htmlspecialchars($service['service_name']); ?></h4>
                                        <p>
                                            <?php echo htmlspecialchars($service['service_description']); ?>
                                            
                                            <?php if (!empty($duration)): ?>
                                                <small style="display: block; font-style: italic; color: #777;">Duración: <?php echo $duration; ?></small>
                                            <?php endif; ?>
                                        </p>
                                        <span class="price">$<?php echo number_format($service['service_price'], 2); ?></span>                                         
                                        <a href="appointment.php?service_id=<?php echo $service['service_id']; ?>" 
                                            class="default_btn" 
                                            style="margin-top: 15px; display:inline-block;">Reservar Ahora
                                        </a>
                                    </li>
                                <?php
                                } // Fin foreach de servicios
                                ?>
                            </ul>
                        </div>
                    </div>
            <?php
                }
            } // Fin foreach de categorías
            ?>
        </div>
    </div>
</section>

<style>
.price_wrap {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid #ddd;
    border-radius: 8px;
    background-color: #fff;
    text-align: center;
}
.price_list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.price_list li {
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px dashed #eee;
}
.price_list h4 {
    margin: 5px 0 3px 0;
    font-size: 18px;
}
.price_list p {
    margin: 0 0 3px 0;
    font-size: 14px;
}
.price_list .price {
    font-weight: bold;
    color: #333;
    display: block; 
    margin-bottom: 5px; 
}
.default_btn {
    /* Asumiendo estilos de botón */
    margin-top: 15px; 
    display: inline-block; 
}
.service-image {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
    display: block;
    margin-bottom: 5px;
}
</style>


<?php include "./Includes/templates/footer.php"; ?>