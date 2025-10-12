<?php
$host = 'localhost';
$port = 3307; // puerto de MySQL en XAMPP
$db   = 'barberia';
$user = 'root';
$pass = '';

try {
    $con = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $con->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
