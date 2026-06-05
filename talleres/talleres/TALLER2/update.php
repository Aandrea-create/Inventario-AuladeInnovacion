<?php
$conn = new mysqli("localhost", "root", "", "crud_computadoras");

$id = $_GET['id'];
$computadora = $conn->query("SELECT * FROM computadoras2 WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'];
    $denominacion = $_POST['denominacion'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $tipo = $_POST['tipo'];
    $color = $_POST['color'];
    $serie = $_POST['serie'];
    $dimensiones = $_POST['dimensiones'];
    $situacion = $_POST['situacion'];
    $estado = $_POST['estado'];
    $observacion = $_POST['observacion'];
    $imagen = $computadora['imagen'];

    if (!empty($_FILES['imagen']['name'])) {
        $imagen = time() . '_' . $_FILES['imagen']['name'];
        move_uploaded_file($_FILES['imagen']['tmp_name'], "uploads/" . $imagen);
    }

    $stmt = $conn->prepare("UPDATE computadoras2 SET codigo = ?, denominacion = ?, marca = ?, modelo = ?, tipo = ?, color = ?, serie = ?, dimensiones = ?, situacion = ?, estado = ?, observacion = ?, imagen = ? WHERE id = ?");
    $stmt->bind_param("ssssssssssssi", $codigo, $denominacion, $marca, $modelo, $tipo, $color, $serie, $dimensiones, $situacion, $estado, $observacion, $imagen, $id);

    if ($stmt->execute()) {
        echo "<script> window.location='index.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar la computadora');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDITAR INFORMACIÓN</title>
    <link rel="stylesheet" href="css/editar.css">
    <!-- Incluye SweetAlert desde una CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container">
        <h1>EDITAR INFORMACIÓN</h1>
        <form id="editForm" action="" method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <label for="codigo">Código:</label>
                <input type="text" id="codigo" name="codigo" value="<?php echo $computadora['codigo']; ?>" required>    
            </div>

            <div class="input-group">
                <label for="denominacion">Denominación:</label>
                <input type="text" id="denominacion" name="denominacion" value="<?php echo $computadora['denominacion']; ?>" required>
            </div>

            <div class="input-group">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" value="<?php echo $computadora['marca']; ?>">
            </div>

            <div class="input-group">
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" value="<?php echo $computadora['modelo']; ?>">
            </div>

            <div class="input-group">
                <label for="tipo">Tipo:</label>
                <input type="text" id="tipo" name="tipo" value="<?php echo $computadora['tipo']; ?>">
            </div>

            <div class="input-group">
                <label for="color">Color:</label>
                <input type="text" id="color" name="color" value="<?php echo $computadora['color']; ?>">
            </div>

            <div class="input-group">
                <label for="serie">Serie:</label>
                <input type="text" id="serie" name="serie" value="<?php echo $computadora['serie']; ?>" required>
            </div>

            <div class="input-group">
                <label for="dimensiones">Dimensiones:</label>
                <input type="text" id="dimensiones" name="dimensiones" value="<?php echo $computadora['dimensiones']; ?>" required>
            </div>

            <div class="input-group">
    <label for="situacion">Situación:</label>
    <select id="situacion" name="situacion">
        <option value="Bueno" <?php echo $computadora['situacion'] === 'Bueno' ? 'selected' : ''; ?>>Bueno</option>
        <option value="Regular" <?php echo $computadora['situacion'] === 'Regular' ? 'selected' : ''; ?>>Regular</option>
        <option value="Mal estado" <?php echo $computadora['situacion'] === 'Mal estado' ? 'selected' : ''; ?>>Mal estado</option>
    </select>
</div>


            <div class="input-group">
                <label for="estado">Estado:</label>
                <select id="estado" name="estado">
                    <option value="ACTIVO" <?php echo $computadora['estado'] === 'ACTIVO' ? 'selected' : ''; ?>>ACTIVO</option>
                    <option value="INACTIVO" <?php echo $computadora['estado'] === 'INACTIVO' ? 'selected' : ''; ?>>INACTIVO</option>
                </select>
            </div>

            <div class="input-full">
                <label for="observacion">Observación:</label>
                <textarea id="observacion" name="observacion"><?php echo $computadora['observacion']; ?></textarea>
            </div>

            <div class="input-group">
                <label for="imagen">Imagen:</label>
                <input type="file" id="imagen" name="imagen" accept="image/*">
            </div>

            <div class="button-container">
                <button type="submit">Actualizar</button>
                <a href="index.php" class="btn-back">Volver</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('editForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Evita el envío automático del formulario

            Swal.fire({
                title: '¿Estás seguro?',
                text: "Los cambios serán permanentes.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, actualizar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Si el usuario confirma, se envía el formulario
                    this.submit();
                }
            });
        });
    </script>
</body>
</html>
