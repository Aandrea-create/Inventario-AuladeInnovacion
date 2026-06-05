<?php
$conn = new mysqli("localhost", "root", "", "crud_computadoras");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Contar los elementos que no están en baja
$sql = "SELECT COUNT(*) AS total FROM computadoras2 WHERE estado != 'baja'";
$result = $conn->query($sql);
$total_contenidos = 0;

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $total_contenidos = $row['total'];
}

$limit = 5; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Seleccionar elementos que no están en baja con paginación
$sql = "SELECT * FROM computadoras2 WHERE estado != 'baja' LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);

// Total de páginas para paginación
$total_sql = "SELECT COUNT(*) as total FROM computadoras2 WHERE estado != 'baja'";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total = $total_row['total'];
$total_pages = ceil($total / $limit);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD de Computadoras</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/css/lightbox.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.4/dist/js/lightbox.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
        .custom-link {
    --bs-primary-rgb: #6c2d2d; /* Cambia este valor al color deseado (rojo, en este caso) */
}
        .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 20px;
        gap: 5px;
        background: #ffffff;
    }

    .page-link.active {
        background-color: #6c2d2d;
        border-color: #6c2d2d;
    }
    .btn-add {
        display: inline-block;
        background: #6c2d2d;
        color: #fff;
        padding: 10px 15px;
        text-decoration: none;
        border-radius: 18px;
        margin-bottom: 2%;
        margin-left: 70%;
        position: absolute;
    }

    .download-icons {
        display: flex;
        gap: 10px;
        margin-top: 60px;
        margin-left: 95%;

    }

    .download-icons a {
        color: #6c2d2d;
        font-size: 2rem;
        transition: color 0.3s;
    }

    .download-icons a:hover {
        color: #d32f2f;
    }
@media (max-width: 1360px) {
    .btn-add {
        margin-left: 30%; /* Ajusta la posición horizontal adecuadamente */
    }
}
@media (max-width: 1024px) {
    .btn-add {
        margin-left: 26%; /* Ajusta más */
        font-size: 1rem; /* Fuente adecuada */
        padding: 8px 12px; /* Botón más compacto */
    }
}
@media (max-width: 1024px) {
    table {
        width: 80%; /* Reduce el ancho aún más */
        margin: 0 auto; /* Centra la tabla */
    }

    table th, table td {
        padding: 5px; /* Reduce el padding para celdas más compactas */
        font-size: 12px; /* Tamaño de fuente más pequeño */
    }

    .container {
        width: 90%; /* Ajusta el contenedor para ocupar menos espacio */
        padding: 10px; /* Reduce el padding del contenedor */
    }
}

@media (max-width: 768px) {
    table {
        width: 100%; /* Usa todo el ancho disponible */
        display: block; /* Habilita el scroll horizontal */
        overflow-x: auto; /* Permite desplazamiento si es necesario */
    }

    table th, table td {
        padding: 3px; /* Muy compacto */
        font-size: 10px; /* Texto más pequeño */
    }

    .container {
        width: 100%; /* Contenedor ocupa todo el ancho */
        padding: 5px; /* Reduce espacio alrededor */
    }

    .btn-add {
        display: block; /* Ocupa toda una fila */
        margin-left: 21%; /* Totalmente centrado */
        font-size: 0.9rem; /* Tamaño más pequeño */
        padding: 8px 10px; /* Menor padding */
        text-align: center; /* Centra el texto */
    }
}
@media (max-width: 500px) {
    .btn-add {
        font-size: 0.7rem; /* Tamaño reducido */
        top:28%;
        padding: 6px 8px; /* Más compacto */
        margin: 5px auto; /* Centrado absoluto */
    }
}
@media (max-width: 430px) {
    .btn-add {
        font-size: 0.7rem; /* Tamaño reducido */
        top:24%;
        padding: 6px 8px; /* Más compacto */
        margin: 5px auto; /* Centrado absoluto */
    }
}

</style>
<body>
    <div class="container">
        <!-- Sección de Navegación -->
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Items</a> 
                </li>
                <li class="nav-item">
                <a class="nav-link text-primary custom-link" href="add.php">Nuevo</a>
                </li>
            </ul>
        </div>
        <h1>TALLER DE CÓMPUTO 2</h1>
        <a href="baja.php" class="btn-add">Dar de baja</a>
        <div class="total-contenidos">
            <p>Total de Items: <span id="total"><?php echo $total_contenidos; ?></span></p>
        </div>
        <div class="search-container">
            <div class="search-box">
                <input type="text" id="search" placeholder="Buscar..." onkeyup="searchComputadoras()">
                <i class="fas fa-search search-icon"></i>
            </div>
        </div>
        <div class="download-icons">
            <a href="generate_pdf.php" title="Descargar PDF">
                <i class="fas fa-file-pdf"></i>
            </a>
            <a href="generate_excel.php" title="Descargar Excel">
                <i class="fas fa-file-excel"></i>
            </a>
        </div>
        <div id="table-container">
            <?php include 'fetch_table.php'; ?>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $('#search').on('keyup', function () {
                var query = $(this).val();
                $.ajax({
                    url: 'fetch_table.php',
                    method: 'GET',
                    data: { search: query },
                    success: function (data) {
                        $('#table-container').html(data); 
                    }
                });
            });
        });
    </script>
    <script>
    document.getElementById('search').addEventListener('input', function () {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('table tbody tr');
        let visibleCount = 0;

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (text.includes(filter)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('total').textContent = visibleCount;
    });
</script>
<script>
function descargarContenido() {
    alert("Se iniciará la descarga del contenido.");
    window.location.href = "generate_pdf.php"; 
}
</script>

</body>
</html>
