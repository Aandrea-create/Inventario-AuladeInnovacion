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
    <style>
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

    <style>
        /* Estilos adaptables y principales */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f7f7f7;
        }

        .container {
            max-width: 70%;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th,
        table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        table th {
            background: #6c2d2d;
            color: #fff;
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
                    <th>Cargo</th>
                    <th>Avatar</th>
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

                    echo "<td>" . htmlspecialchars($fila['cargo']) . "</td>";

                    // Ajustamos la ruta para que sea válida independientemente de donde esté el archivo PHP
                    $avatar = htmlspecialchars($fila['avatar']);
                    $avatarPath = "../../" . $avatar; // Aseguramos que la ruta sea correcta

                    echo "<td>
                            <a href='" . $avatarPath . "' data-fancybox='gallery'>
                                <img src='" . $avatarPath . "' alt='Avatar' class='table-image'>
                            </a>
                          </td>";

                    echo "</tr>";
                }

                mysqli_free_result($resultado);
                mysqli_close($conexion);
                ?>
            </tbody>
        </table>
    </div>

    <script>
        // Filtrar usuarios por nombre o rol
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const searchValue = this.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');

            rows.forEach(row => {
                const name = row.cells[1].textContent.toLowerCase();
                const role = row.cells[4].textContent.toLowerCase();

                row.style.display = (name.includes(searchValue) || role.includes(searchValue)) ? '' : 'none';
            });
        });
    </script>
</body>

</html>
