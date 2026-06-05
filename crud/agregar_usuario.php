<?php
include 'conexiones/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $id_cargo = $_POST['id_cargo'];

    // Verificar si el correo ya existe en la base de datos
    $check_query = "SELECT * FROM usuarios WHERE correo = '$correo'";
    $check_result = mysqli_query($conexion, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'El correo ya está registrado. Intente con otro.'
        ]);
        exit;
    } else {
        // Encriptar la contraseña
        $contraseña_hashed = password_hash($contraseña, PASSWORD_DEFAULT);

        // Subir el archivo de avatar
        $target_dir = "../talleres/uploads/";
        $avatar = $target_dir . basename($_FILES["avatar"]["name"]);
        if (move_uploaded_file($_FILES["avatar"]["tmp_name"], $avatar)) {
            // Consulta para insertar el usuario con la contraseña encriptada
            $query = "INSERT INTO usuarios (nombre, correo, contraseña, id_cargo, avatar) 
                      VALUES ('$nombre', '$correo', '$contraseña_hashed', '$id_cargo', '$avatar')";

            if (mysqli_query($conexion, $query)) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Usuario añadido correctamente'
                ]);
                exit;
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error: ' . mysqli_error($conexion)
                ]);
                exit;
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Error al subir el archivo.'
            ]);
            exit;
        }
    }

    mysqli_close($conexion);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            max-width: 500px;
            width: 100%;
            padding: 25px;
            background: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-container h1 {
            font-size: 1.8rem;
            color: #830001;
            text-align: center;
            margin-bottom: 20px;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .form-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: #830001;
        }

        .form-control {
            border: 1px solid #ced4da;
            border-radius: 8px;
            padding: 10px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus {
            border-color: #830001;
            box-shadow: 0 0 5px rgba(131, 0, 1, 0.4);
        }

        .form-select {
            border-radius: 8px;
            padding: 10px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-select:focus {
            border-color: #830001;
            box-shadow: 0 0 5px rgba(131, 0, 1, 0.4);
        }

        .btn-submit {
            background: #830001;
            color: #ffffff;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-submit:hover {
            background: #6b0000;
            transform: scale(1.05);
        }

        .btn-submit:active {
            transform: scale(1);
        }

        .upload-info {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 5px;
        }

        .mb-3 {
            margin-bottom: 15px;
        }

        .w-100 {
            width: 100%;
        }

        .btn-back {
            display: block;
            margin-top: 15px;
            background: #6c757d;
            color: #ffffff;
            padding: 10px;
            border-radius: 8px;
            text-align: center;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.2s;
        }

        .btn-back:hover {
            background: #5a6268;
            transform: scale(1.05);
        }

        .btn-back:active {
            transform: scale(1);
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h1>Agregar Nuevo Usuario</h1>
        <form id="userForm" action="agregar_usuario.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label">Correo Electrónico:</label>
                <input type="email" class="form-control" id="correo" name="correo" required>
            </div>
            <div class="mb-3">
                <label for="contraseña" class="form-label">Contraseña:</label>
                <input type="password" class="form-control" id="contraseña" name="contraseña" required
                    pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                    title="La contraseña debe contener al menos 8 caracteres, una mayúscula y un número.">
            </div>
            <div class="mb-3">
                <label for="id_cargo" class="form-label">Cargo:</label>
                <select class="form-select" id="id_cargo" name="id_cargo" required>
                    <?php
                    $result = mysqli_query($conexion, "SELECT id, descripcion FROM cargo");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . $row['id'] . "'>" . $row['descripcion'] . "</option>";
                    }
                    mysqli_free_result($result);
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="avatar" class="form-label">Avatar:</label>
                <input type="file" class="form-control" id="avatar" name="avatar" required>
                <div class="upload-info">Sube un archivo de imagen (JPG, PNG).</div>
            </div>
            <button type="submit" class="btn btn-submit w-100">Añadir Usuario</button>
        </form>
        <a href="inicio.php" class="btn btn-back">Volver</a>
    </div>

    <script>
        document.getElementById('userForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            let formData = new FormData(this);
            
            fetch('agregar_usuario.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'error') {
                    Swal.fire({
                        icon: 'error',
                        title: '¡Error!',
                        text: data.message,
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#830001'
                    });
                } else if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: data.message,
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#830001'
                    }).then(function() {
                        window.location.href = 'inicio.php';
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: '¡Error!',
                    text: 'Ha ocurrido un error al procesar la solicitud.',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#830001'
                });
            });
        });
    </script>
</body>

</html>