<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

$nombre = $_SESSION['nombre'];
$rol = $_SESSION['rol'];
$correo_electronico = $_SESSION['correo'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.5.0/dist/sweetalert2.min.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f7f7f7;
        }

        .container {
            max-width: 75%;
            /* Reduce el ancho máximo */
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }

        table th {
            background: #6c2d2d;
            color: #fff;
        }

        /* Estilo para el correo electrónico */
        table td:nth-child(3) {
            word-wrap: break-word;
            word-break: break-word;
        }

        .btn-add {
            display: inline-block;
            background: #6c2d2d;
            color: #fff;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 18px;
            margin-bottom: 20px;
        }

        .btn-add:hover {
            background: #842525;
        }

        .table-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        .search-box {
            margin-bottom: 20px;
            display: flex;
            justify-content: flex-end;
        }

        .search-box input {
            padding: 10px;
            width: 50%;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .btn-action {
            display: inline-block;
            padding: 5px 10px;
            font-size: 14px;
            text-decoration: none;
            color: #fff;
            border-radius: 5px;
        }

        .btn-edit {
            background: #ffc107;
        }

        .btn-edit:hover {
            background: #e0a800;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-delete:hover {
            background: #c82333;
        }
    </style>


</head>

<body>
    <div class="container">
        <!-- Sección de Navegación -->
        <div class="col-12">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" href="#">Lista</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-primary" href="agregar_usuario.php">Nuevo</a>
                </li>
            </ul>
        </div>
        <h1>GESTIÓN DE USUARIOS</h1>
        <p>A continuación se muestra lista de usuarios registrados:</p>
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Buscar por nombre o rol">
        </div>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Correo Electrónico</th>
                    <th>Contraseña</th>
                    <th>Cargo</th>
                    <th>Avatar</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include 'conexiones/db.php';

                $consulta = "SELECT usuarios.id, usuarios.nombre, usuarios.correo, usuarios.contraseña, 
                             cargo.descripcion AS cargo, usuarios.avatar
                             FROM usuarios
                             INNER JOIN cargo ON usuarios.id_cargo = cargo.id";
                $resultado = mysqli_query($conexion, $consulta);

                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($fila['id']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['nombre']) . "</td>";
                    echo "<td>" . htmlspecialchars($fila['correo']) . "</td>";

                    // Mostrar contraseña censurada
                    $longitud_mascara = 8;
                    $contraseña_censurada = str_repeat('*', $longitud_mascara) . substr($fila['contraseña'], -2);
                    echo "<td>" . htmlspecialchars($contraseña_censurada) . "</td>";

                    echo "<td>" . htmlspecialchars($fila['cargo']) . "</td>";
                    echo "<td>
                            <a href='" . htmlspecialchars($fila['avatar']) . "' data-fancybox='gallery'>
                                <img src='" . htmlspecialchars($fila['avatar']) . "' alt='Avatar' class='table-image'>
                            </a>
                          </td>";
                    echo "<td>";
                    echo "<a href='editar_usuario.php?id=" . $fila['id'] . "' class='btn-action btn-edit'>
                            <i class='fas fa-edit'></i>
                          </a>";
                    echo "<a href='eliminar_usuario.php?id=" . $fila['id'] . "' class='btn-action btn-delete' onclick='return confirm(\"¿Estás seguro de que deseas eliminar este usuario?\")'>
                            <i class='fas fa-trash'></i>
                          </a>";
                    echo "</td>";
                    echo "</tr>";
                }

                mysqli_free_result($resultado);
                mysqli_close($conexion);
                ?>
            </tbody>
        </table>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                const role = row.cells[4].textContent.toLowerCase();

                row.style.display = (name.includes(searchValue) || role.includes(searchValue)) ? '' : 'none';
            });
        });

        <?php
        if (isset($_GET['mensaje'])) {
            echo "
            Swal.fire({
                title: 'Éxito!',
                text: '" . htmlspecialchars($_GET['mensaje']) . "',
                icon: 'success',
                confirmButtonText: 'Aceptar'
            });
            ";
        }
        ?>
    </script>

</body>

</html>