<?php
include 'conexiones/db.php';

session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// Obtener el tipo de usuario antes de eliminarlo
$query = "SELECT id_cargo FROM usuarios WHERE id='$id'";
$result = mysqli_query($conexion, $query);
$row = mysqli_fetch_assoc($result);
$cargo_id = $row['id_cargo'];

// Verificar si el usuario es administrador (por ejemplo, si el id_cargo es 1, puedes cambiar esto según tu base de datos)
$is_admin = ($cargo_id == 1);

// Realizar la eliminación del usuario
$query = "DELETE FROM usuarios WHERE id='$id'";

if (mysqli_query($conexion, $query)) {
    // Definir el mensaje dependiendo de si es un usuario o un administrador
    $mensaje = $is_admin ? "Administrador eliminado correctamente" : "Usuario eliminado correctamente";
    // Redirigir con el mensaje
    header("Location: inicio.php?mensaje=" . urlencode($mensaje));
} else {
    echo "Error: " . mysqli_error($conexion);
    exit;
}

mysqli_close($conexion);
?>
