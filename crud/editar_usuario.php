<?php
include 'conexiones/db.php';

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $id_cargo = $_POST['id_cargo'];

    // Verificar si el correo existe y no pertenece al usuario actual
    $check_query = "SELECT * FROM usuarios WHERE correo = '$correo' AND id != '$id'";
    $check_result = mysqli_query($conexion, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'El correo ya está registrado. Intente con otro.'
        ]);
        exit;
    }

    // Procesar subida de archivo
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == UPLOAD_ERR_OK) {
        $nombreArchivo = basename($_FILES['avatar']['name']);
        $directorioDestino = "../talleres/uploads/" . $nombreArchivo;

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $directorioDestino)) {
            $avatar = $directorioDestino;
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Error al subir el archivo.'
            ]);
            exit;
        }
    } else {
        $avatar = $_POST['avatar_actual'];
    }

    // Preparar la consulta SQL base
    $query = "UPDATE usuarios SET nombre='$nombre', correo='$correo', id_cargo='$id_cargo', avatar='$avatar'";

    // Solo añadir la contraseña a la consulta si se proporcionó una nueva
    if (!empty(trim($contraseña))) {
        $contraseña_hashed = password_hash($contraseña, PASSWORD_DEFAULT);
        $query .= ", contraseña='$contraseña_hashed'";
    }

    $query .= " WHERE id='$id'";

    if (mysqli_query($conexion, $query)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Datos actualizados correctamente'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Error: ' . mysqli_error($conexion)
        ]);
    }

    mysqli_close($conexion);
    exit();
}

$result = mysqli_query($conexion, "SELECT * FROM usuarios WHERE id='$id'");
$usuario = mysqli_fetch_assoc($result);
mysqli_free_result($result);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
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

        /* Botón de volver */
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
    <script>
        function togglePassword() {
            const passwordField = document.getElementById('contraseña');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form');
            const passwordInput = document.getElementById('contraseña');

            // Remover el required y validación si el campo está vacío
            passwordInput.addEventListener('input', function () {
                if (this.value === '') {
                    this.removeAttribute('required');
                    this.removeAttribute('pattern');
                } else {
                    this.setAttribute('pattern', '(?=.*\\d)(?=.*[a-z])(?=.*[A-Z]).{8,}');
                }
            });

            form.addEventListener('submit', function (e) {
                e.preventDefault();

                // Validar la contraseña solo si no está vacía
                const password = passwordInput.value.trim();
                if (password !== '') {
                    const pattern = /(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}/;
                    if (!pattern.test(password)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error de validación',
                            text: 'La contraseña debe tener al menos 8 caracteres, incluir una mayúscula y un número',
                            confirmButtonText: 'Aceptar',
                            confirmButtonColor: '#830001'
                        });
                        return;
                    }
                }

                let formData = new FormData(this);

                fetch(`editar_usuario.php?id=<?php echo $id; ?>`, {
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
                            }).then(function () {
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
        });
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body>
    <div class="form-container">
        <h1>Editar Usuario</h1>
        <form action="editar_usuario.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre:</label>
                <input type="text" id="nombre" name="nombre" class="form-control"
                    value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" class="form-control"
                    value="<?php echo htmlspecialchars($usuario['correo']); ?>" required>
            </div>
            <div class="mb-3">
                <label for="contraseña" class="form-label">Contraseña:</label>
                <div class="input-group">
                    <input type="password" id="contraseña" name="contraseña" class="form-control"
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                        title="La contraseña debe tener al menos 8 caracteres, incluir una mayúscula y un número">
                    <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                        <i id="togglePasswordIcon" class="bi bi-eye"></i>
                    </button>
                </div>
                <small class="text-muted">Deja este campo vacío si no deseas cambiar la contraseña actual.</small>
            </div>
            <div class="mb-3">
                <label for="id_cargo" class="form-label">Cargo:</label>
                <select id="id_cargo" name="id_cargo" class="form-select" required>
                    <?php
                    $result = mysqli_query($conexion, "SELECT id, descripcion FROM cargo");
                    while ($row = mysqli_fetch_assoc($result)) {
                        $selected = $row['id'] == $usuario['id_cargo'] ? 'selected' : '';
                        echo "<option value='" . $row['id'] . "' $selected>" . $row['descripcion'] . "</option>";
                    }
                    mysqli_free_result($result);
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="avatar" class="form-label">Avatar:</label>
                <input type="file" id="avatar" name="avatar" class="form-control">
                <input type="hidden" name="avatar_actual" value="<?php echo htmlspecialchars($usuario['avatar']); ?>">
                <?php if (!empty($usuario['avatar'])): ?>
                    <img src="<?php echo htmlspecialchars($usuario['avatar']); ?>" alt="Avatar"
                        style="max-width: 100px; margin-top: 10px;">
                <?php endif; ?>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-custom">Actualizar Usuario</button>
            </div>
        </form>
        <br><a href="inicio.php" class="btn btn-submit w-100">Volver</a>
    </div>
</body>

</html>