<?php
$conn = new mysqli("localhost", "root", "", "crud_computadoras");

$id = $_GET['id'];

if ($conn->query("DELETE FROM computadoras3 WHERE id = $id")) {
    echo "<script>alert('Computadora eliminada correctamente'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Error al eliminar la computadora'); window.location='index.php';</script>";
}
?>
