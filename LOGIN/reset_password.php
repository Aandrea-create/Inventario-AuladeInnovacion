<?php
date_default_timezone_set('America/Lima');
session_start();
include '../crud/conexiones/db.php'; // Incluye el archivo de conexión

// Conexión a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "login");

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Verificar si el token está presente en la sesión
if (isset($_SESSION['token'])) {
    $token = $_SESSION['token']; // Obtén el token desde la sesión

    // Escapar el token para evitar inyección SQL
    $token = mysqli_real_escape_string($conexion, $token);

    // Consulta para verificar el token y su expiración
    $consulta = "SELECT correo, token_expira FROM usuarios WHERE token = '$token'";
    $resultado = mysqli_query($conexion, $consulta);

    if ($fila = mysqli_fetch_assoc($resultado)) {
        $correo = $fila['correo'];
        $token_expira = $fila['token_expira'];

        // Verificar si el token ha expirado
        if (strtotime($token_expira) > time()) {
            // Si el formulario fue enviado
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $nueva_contraseña = trim($_POST['nueva_contraseña']);
                $confirmar_contraseña = trim($_POST['confirmar_contraseña']);

                // Verificar que las contraseñas coincidan
                if ($nueva_contraseña === $confirmar_contraseña) {
                    // Encriptar la contraseña
                    $password_hash = password_hash($nueva_contraseña, PASSWORD_DEFAULT);

                    // Actualizar la contraseña en la base de datos y eliminar el token
                    $update_query = "UPDATE usuarios SET contraseña = '$password_hash', token = NULL, token_expira = NULL WHERE correo = '$correo'";
                    if (mysqli_query($conexion, $update_query)) {
                        // Limpiar el token de la sesión
                        unset($_SESSION['token']);

                        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                        echo "<script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Contraseña actualizada',
                                        text: 'Tu contraseña ha sido actualizada exitosamente.',
                                        confirmButtonText: 'Aceptar'
                                    }).then(function() {
                                        window.location.href = 'index.php'; // Redirigir al login
                                    });
                                });
                              </script>";
                    } else {
                        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                        echo "<script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'No se pudo actualizar la contraseña. Intenta nuevamente.',
                                        confirmButtonText: 'Aceptar'
                                    });
                                });
                              </script>";
                    }
                } else {
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                    echo "<script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: 'Las contraseñas no coinciden.',
                                    confirmButtonText: 'Aceptar'
                                });
                            });
                          </script>";
                }
            }
        } else {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Token expirado',
                            text: 'El enlace de restablecimiento ha caducado. Solicita uno nuevo.',
                            confirmButtonText: 'Aceptar'
                        }).then(function() {
                            window.location.href = 'index.php'; // Redirigir al formulario de recuperación
                        });
                    });
                  </script>";
        }
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Token inválido',
                        text: 'El enlace de restablecimiento no es válido. Solicita uno nuevo.',
                        confirmButtonText: 'Aceptar'
                    }).then(function() {
                        window.location.href = 'index.php'; // Redirigir al formulario de recuperación
                    });
                });
              </script>";
    }

    mysqli_free_result($resultado);
    mysqli_close($conexion);
} else {
    header("Location: index.php"); // Redirigir si no hay token en la sesión
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
body {
    background-color: #f4f4f4;
    display: flex;
    justify-content: center; /* Horizontal centering */
    align-items: center;     /* Vertical centering */
    min-height: 100vh;
    margin: 0;
    padding: 0;
}

.reset-container {
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    padding: 30px;
    max-width: 500px;
    width: 100%;
    margin: 0 auto; /* Additional horizontal centering */
}
        .btn-custom {
            background-color: #830001;
            color: white;
            border: none;
        }
        .btn-custom:hover {
            background-color: #6a0000;
            color: white;
        }
        .form-label {
            font-weight: 600;
        }
        .password-requirements {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="reset-container">
            <div class="text-center mb-4">
                <h2 class="mb-3" style="color: #830001;">
                    <i class="fas fa-lock me-2"></i>Restablecer Contraseña
                </h2>
                <p class="text-muted">Ingresa tu nueva contraseña</p>
            </div>
            
            <form method="POST" action="" id="resetPasswordForm" onsubmit="return validatePassword()">
                <div class="mb-3">
                    <label for="nueva_contraseña" class="form-label">Nueva Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background-color: #830001; color: white;">
                            <i class="fas fa-key"></i>
                        </span>
                        <input type="password" 
                               class="form-control" 
                               id="nueva_contraseña" 
                               name="nueva_contraseña"
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                               title="La contraseña debe tener al menos 8 caracteres, incluir una mayúscula y un número"
                               required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword1">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="password-requirements">
                        * Mínimo 8 caracteres
                        * Al menos una mayúscula
                        * Al menos un número
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="confirmar_contraseña" class="form-label">Confirmar Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text" style="background-color: #830001; color: white;">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" 
                               class="form-control" 
                               id="confirmar_contraseña" 
                               name="confirmar_contraseña"
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                               title="La contraseña debe tener al menos 8 caracteres, incluir una mayúscula y un número"
                               required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword2">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-custom btn-lg">
                        <i class="fas fa-sync-alt me-2"></i>Actualizar Contraseña
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password match validation
        function validatePassword() {
            var nuevaContraseña = document.getElementById('nueva_contraseña');
            var confirmarContraseña = document.getElementById('confirmar_contraseña');
            
            if (nuevaContraseña.value !== confirmarContraseña.value) {
                alert('Las contraseñas no coinciden');
                return false;
            }
            return true;
        }

        // Toggle password visibility
        document.getElementById('togglePassword1').addEventListener('click', function() {
            togglePasswordVisibility('nueva_contraseña', this);
        });

        document.getElementById('togglePassword2').addEventListener('click', function() {
            togglePasswordVisibility('confirmar_contraseña', this);
        });

        function togglePasswordVisibility(inputId, button) {
            var input = document.getElementById(inputId);
            var icon = button.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>