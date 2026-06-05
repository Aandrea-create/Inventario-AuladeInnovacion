<?php
$conexion = mysqli_connect("localhost", "root", "", "login");

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
