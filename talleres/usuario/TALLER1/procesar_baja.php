<?php
$conn = new mysqli("localhost", "root", "", "crud_computadoras");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['seleccionados'])) {
        $ids = $_POST['seleccionados'];
        $id_list = implode(",", $ids);

        // Cambiar el estado a 'Baja' de los IDs seleccionados
        $sql = "UPDATE computadoras SET estado = 'Baja' WHERE id IN ($id_list)";
        if ($conn->query($sql) === TRUE) {
            echo "Computadoras actualizadas correctamente.";
        } else {
            echo "Error al actualizar: " . $conn->error;
        }
    } else {
        echo "No seleccionaste ninguna computadora.";
    }
} else {
    echo "Método no permitido.";
}

$conn->close();
?>
