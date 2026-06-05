<?php
// Conexión a la base de datos
$conn = new mysqli("localhost", "root", "", "crud_computadoras");

// Verificar conexión
if ($conn->connect_error) {
    die("Error al conectar a la base de datos: " . $conn->connect_error);
}

// Consulta para obtener computadoras "INACTIVAS"
$query_visualizacion = "SELECT * FROM computadoras WHERE estado = 'INACTIVO'";
$result_visualizacion = $conn->query($query_visualizacion);

// Depuración: Verificar conexión y consulta
if (!$result_visualizacion) {
    die("Error en la consulta SQL: " . $conn->error);
}

if ($result_visualizacion->num_rows > 0) {
    echo "Se encontraron " . $result_visualizacion->num_rows . " registros inactivos.<br>";
} else {
    echo "No se encontraron registros con estado 'INACTIVO'.<br>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visualización de Computadoras Inactivas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2 class="text-center">Computadoras Dadas de Baja</h2>
        <table class="table table-bordered table-striped mt-4">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Código</th>
                    <th>Denominación</th>
                    <th>Marca</th>
                    <th>Estado</th>
                    <th>Imagen</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result_visualizacion->num_rows > 0) {
                    $count = 1; // Contador para numerar filas
                    while ($row = $result_visualizacion->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$count}</td>";
                        echo "<td>{$row['codigo']}</td>";
                        echo "<td>{$row['denominacion']}</td>";
                        echo "<td>{$row['marca']}</td>";
                        echo "<td><span class='badge bg-danger'>{$row['estado']}</span></td>";
                        echo "<td><img src='uploads/{$row['imagen']}' alt='Imagen' style='width: 100px;'></td>";
                        echo "</tr>";
                        $count++;
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No se encontraron computadoras dadas de baja</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
