<?php
$conn = new mysqli("localhost", "root", "", "crud_computadoras");

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $result = $conn->query("SELECT * FROM computadoras3 WHERE id = $id");

    if ($result->num_rows > 0) {
        $computadora = $result->fetch_assoc();
    } else {
        echo "Computadora no encontrada.";
        exit();
    }
} else {
    echo "ID no proporcionado.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INFORMACIÓN DETALLADA</title>
    <link rel="stylesheet" href="css/view.css">
    
    <link href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>INFORMACIÓN DETALLADA</h1>

        <div class="computer-details">
            <div class="info-container">
                <div class="text-info">
                    <h2><?php echo $computadora['denominacion']; ?></h2>
                    <p><strong>Código:</strong> <?php echo $computadora['codigo']; ?></p>
                    <p><strong>Marca:</strong> <?php echo $computadora['marca']; ?></p>
                    <p><strong>Modelo:</strong> <?php echo $computadora['modelo']; ?></p>
                    <p><strong>Tipo:</strong> <?php echo $computadora['tipo']; ?></p>
                    <p><strong>Color:</strong> <?php echo $computadora['color']; ?></p>
                    <p><strong>Serie:</strong> <?php echo $computadora['serie']; ?></p>
                    <p><strong>Dimensiones:</strong> <?php echo $computadora['dimensiones']; ?></p>
                    <p><strong>Situación:</strong> <?php echo $computadora['situacion']; ?></p>
                    <p><strong>Estado:</strong> <?php echo $computadora['estado']; ?></p>
                    <p><strong>Observación:</strong> <?php echo nl2br($computadora['observacion']); ?></p>
                </div>
                
                <div class="image-info">
                    <a href="uploads/<?php echo $computadora['imagen']; ?>" data-fancybox="gallery" data-caption="Imagen de la computadora">
                        <img src="uploads/<?php echo $computadora['imagen']; ?>" alt="Imagen de la computadora" class="computer-image">
                    </a>
                </div>
            </div>

            <div class="btn-container">
                <a href="index.php" class="btn-back">Volver a la lista</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
</body>
</html>
