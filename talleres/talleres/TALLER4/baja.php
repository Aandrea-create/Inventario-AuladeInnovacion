<?php
session_start(); // Iniciar sesión para guardar las computadoras seleccionadas

$conn = new mysqli("localhost", "root", "", "crud_computadoras");

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Parámetros de búsqueda
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Consulta para visualizar computadoras inactivas
$query_inactivos = "SELECT * FROM computadoras4 WHERE estado = 'Inactivo'";
if ($search) {
    $query_inactivos .= " AND (codigo LIKE '%$search%' 
                               OR denominacion LIKE '%$search%' 
                               OR marca LIKE '%$search%')";
}
$result_inactivos = $conn->query($query_inactivos);

// Procesar la baja de computadoras
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['seleccionados'])) {
    // Registrar las computadoras seleccionadas para baja
    $seleccionados = $_POST['seleccionados'];
    $motivo = $_POST['motivo'];
    foreach ($seleccionados as $id) {
        // Actualizar estado, motivo y fecha de baja en la base de datos
        $query_update = "UPDATE computadoras4 SET estado = 'Baja', motivo = '$motivo', fecha_baja = NOW() WHERE id = $id";
        $conn->query($query_update);
    }

    // Redirigir a la sección de visualización
    header("Location: #visualizacion");
    exit;
}

// Consulta para visualizar computadoras de baja, ordenadas por fecha de baja de la más reciente a la menos reciente
$query_baja = "SELECT * FROM computadoras4 WHERE estado = 'Baja' ORDER BY fecha_baja DESC";
$result_baja = $conn->query($query_baja);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Computadoras</title>

    <!-- Agregar Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Incluir SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <!-- Fancybox CSS -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

<!-- Fancybox JS -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
</head>

<body>
    <div class="container mt-4">
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" href="#seleccion" data-bs-toggle="tab">SELECCION</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#visualizacion" data-bs-toggle="tab">VISUALIZACION</a>
                </li>
            </ul>
        </div>

        <div class="tab-content mt-4">
            <!-- SECCIÓN SELECCION -->
            <div class="tab-pane fade show active" id="seleccion">
                <h3>Items Inactivos - Selección</h3>
                <form id="bajaForm" action="" method="POST">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Seleccionar</th>
                                <th>#</th>
                                <th>Código</th>
                                <th>Denominación</th>
                                <th>Marca</th>
                                <th>Imagen</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if ($result_inactivos->num_rows > 0) {
                                $count = 1;
                                while ($row = $result_inactivos->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td><input type='checkbox' name='seleccionados[]' value='{$row['id']}'></td>";
                                    echo "<td>{$count}</td>";
                                    echo "<td>{$row['codigo']}</td>";
                                    echo "<td>{$row['denominacion']}</td>";
                                    echo "<td>{$row['marca']}</td>";
                                    echo "<td><img src='uploads/{$row['imagen']}' alt='Imagen' style='width: 50px;'></td>";
                                    echo "</tr>";
                                    $count++;
                                }
                            } else {
                                echo "<tr><td colspan='6'>No se encontraron computadoras inactivas</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                    <button type="button" class="btn btn-danger" id="confirmarBaja">Confirmar Baja</button>
                </form>
                <input type="hidden" name="motivo_baja" id="motivoBajaInput">
            </div>

            <!-- SECCIÓN VISUALIZACION -->
            <div class="tab-pane fade" id="visualizacion">
                <h3>Items de Baja</h3>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Código</th>
                            <th>Denominación</th>
                            <th>Marca</th>
                            <th>Fecha de Baja</th>
                            <th>Motivo</th>
                            <th>Imagen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Mostrar las computadoras de baja
                        if ($result_baja->num_rows > 0) {
                            $count = 1;
                            while ($row = $result_baja->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>{$count}</td>";
                                echo "<td>{$row['codigo']}</td>";
                                echo "<td>{$row['denominacion']}</td>";
                                echo "<td>{$row['marca']}</td>";
                                echo "<td>{$row['fecha_baja']}</td>";
                                echo "<td>{$row['motivo']}</td>";
                                echo "<td><img src='uploads/{$row['imagen']}' alt='Imagen' style='width: 50px;'></td>";
                                echo "</tr>";
                                $count++;
                            }
                        } else {
                            echo "<tr><td colspan='7'>No se han dado de baja computadoras</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Confirmar baja con motivo usando SweetAlert2
        document.getElementById('confirmarBaja').addEventListener('click', function () {
            const seleccionados = document.querySelectorAll('input[name="seleccionados[]"]:checked');

            if (seleccionados.length === 0) {
                Swal.fire('Error', 'Debe seleccionar al menos un item.', 'error');
                return;
            }

            Swal.fire({
                title: 'Motivo de la baja',
                input: 'text',
                inputPlaceholder: 'Escriba el motivo',
                showCancelButton: true,
                confirmButtonText: 'Aceptar',
                cancelButtonText: 'Cancelar',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Debe escribir un motivo.';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Crear un input oculto para el motivo
                    const form = document.getElementById('bajaForm');
                    const motivoInput = document.createElement('input');
                    motivoInput.type = 'hidden';
                    motivoInput.name = 'motivo';
                    motivoInput.value = result.value;
                    form.appendChild(motivoInput);

                    // Enviar el formulario
                    form.submit();
                }
            });
        });

        
    </script>
</body>

</html>
