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
    $_SESSION['seleccionados'] = $_POST['seleccionados'];
    foreach ($_SESSION['seleccionados'] as $id) {
        // Actualizar estado y fecha de baja en la base de datos
        $query_update = "UPDATE computadoras4 SET estado = 'Baja', fecha_baja = NOW() WHERE id = $id";
        $conn->query($query_update);
    }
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
</head>
<style>
    .custom-link {
        --bs-primary-rgb: #6c2d2d;
        /* Cambia este valor al color deseado (rojo, en este caso) */
    }

    .nav-link.custom-link {
        color: #6c2d2d;
    }
</style>
<body>
<div class="container mt-4">
    <div class="col-12">
        <ul class="nav nav-tabs">

            <li class="nav-item">
                <a class="nav-link text-active custom-link" href="#visualizacion" data-bs-toggle="tab">VISUALIZACION</a>
            </li>
        </ul>
    </div>

    <div class="tab-content mt-4">
       

        <!-- SECCIÓN VISUALIZACION -->
        <div class="tab-pane active" id="visualizacion">
            <h3>Computadoras de Baja</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Código</th>
                        <th>Denominación</th>
                        <th>Marca</th>
                        <th>Fecha de Baja</th>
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
                            echo "<td><img src='uploads/{$row['imagen']}' alt='Imagen' style='width: 50px;' data-bs-toggle='modal' data-bs-target='#imageModal' data-bs-img='uploads/{$row['imagen']}' data-bs-denominacion='{$row['denominacion']}' data-bs-codigo='{$row['codigo']}'></td>";
                            echo "</tr>";
                            $count++;
                        }
                    } else {
                        echo "<tr><td colspan='6'>No se han dado de baja computadoras</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para mostrar la imagen grande -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel"></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <img id="modalImage" src="" alt="Imagen" class="img-fluid" style="width: 80%;">
            </div>
        </div>
    </div>
</div>

<script>
    // Mostrar la imagen seleccionada en el modal y actualizar el título
    const imageElements = document.querySelectorAll('img[data-bs-toggle="modal"]');
    imageElements.forEach(img => {
        img.addEventListener('click', function() {
            const modalImage = document.getElementById('modalImage');
            modalImage.src = this.getAttribute('data-bs-img');
            
            // Cambiar el título del modal a denominación y código
            const modalTitle = document.getElementById('imageModalLabel');
            modalTitle.textContent = `Denominación: ${this.getAttribute('data-bs-denominacion')} | Código: ${this.getAttribute('data-bs-codigo')}`;
        });
    });

    // Confirmar baja usando SweetAlert2
    document.getElementById('confirmarBaja').addEventListener('click', function() {
        Swal.fire({
            title: '¿Estás seguro de dar de baja las computadoras seleccionadas?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, dar de baja',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si se confirma, enviar el formulario
                document.getElementById('bajaForm').submit();
            }
        });
    });
</script>

</body>
</html>
