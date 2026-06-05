<?php
session_start();
$alert_type = isset($_SESSION['alert_type']) ? $_SESSION['alert_type'] : null;
$alert_message = isset($_SESSION['alert_message']) ? $_SESSION['alert_message'] : null;

// Clear the session alert after retrieving it
unset($_SESSION['alert_type']);
unset($_SESSION['alert_message']);

// Inicializa la variable $error_message en vacío por defecto
$error_message = "";

// Verificamos si hay un mensaje de error en la sesión
if (isset($_SESSION['error'])) {
    $error_message = $_SESSION['error'];
    unset($_SESSION['error']);  // Limpiar el mensaje de error de la sesión
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <?php if ($alert_type): ?>
<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: '<?php echo $alert_type; ?>',
            title: '<?php echo $alert_type == 'success' ? 'Éxito' : 'Error'; ?>',
            text: '<?php echo htmlspecialchars($alert_message); ?>',
            confirmButtonText: 'Aceptar'
        });
    });
</script>
<?php endif; ?>

    <style>
        /* Estilo para la ventana emergente */
        #errorPopup {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        #errorPopupContent {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            width: 80%;
            text-align: center;
        }

        #errorPopupContent i {
            color: #830001;
            /* Color del ícono */
        }

        #errorPopupContent p {
            color: #830001;
            /* Color del texto */
        }

        /* Estilo para el modal de recuperación de contraseña */
        #resetPasswordModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
            z-index: 10000;
        }

        #resetPasswordModalContent {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 400px;
            text-align: center;
            display: flex;
            flex-direction: column;
            /* Asegura que los botones se apilen verticalmente */
            align-items: center;
            /* Centra los botones horizontalmente */
            justify-content: center;
            /* Centra los botones verticalmente */
        }

        #resetPasswordModalContent h2 {
            color: #830001;
        }

        #resetPasswordModalContent p {
            margin-top: 1%;
            color: rgb(0, 0, 0);
        }

        #resetPasswordModalContent input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        #resetPasswordModalContent button {
            background-color: #830001;
            color: white;
            border: none;
            padding: 10px 20px;
            /* Más espacio para que se vean más grandes */
            border-radius: 5px;
            cursor: pointer;
            width: 75%;
            /* 75% del ancho del contenedor */
            margin: 10px 0;
            /* Separación entre los botones */
            display: block;
            /* Asegura que se comporten como bloques */
        }

        #resetPasswordModalContent .recuperación {
            width: 100%;
        }

        #resetPasswordModalContent button:hover {
            background-color: #660000;
        }
    
    </style>
</head>

<body>
    <div class="container">
        <div class="login-section">
            <div class="logo">
                <img src="imagenes/logo.png" alt="Logo del colegio">
                <div class="line"></div>
                <h1>INICIO DE SESIÓN</h1>
            </div>

            <div class="message-container">
                <?php
                if ($error_message): ?>
                    <div id="errorPopup">
                        <div id="errorPopupContent">
                            <p><i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?></p>
                            <img src="imagenes/icons8-error.gif" alt="Error GIF" width="50">
                            <!-- Ajusta el tamaño según sea necesario -->
                        </div>
                    </div>
                    <script>
                        // Mostrar el popup
                        document.getElementById("errorPopup").style.display = "flex";

                        // Cerrar el popup cuando se haga clic en cualquier parte
                        document.getElementById("errorPopup").addEventListener("click", function () {
                            document.getElementById("errorPopup").style.display = "none";
                        });
                    </script>
                <?php endif; ?>
            </div>

            <form action="validar.php" method="POST">
                <div class="input-group">
                    <label for="username"><i class="fas fa-user"></i></label>
                    <input type="email" id="username" name="correo" placeholder="Usuario" required>
                </div>
                <div class="input-group">
                    <label for="password"><i class="fas fa-lock"></i></label>
                    <input type="password" id="password" name="contraseña" placeholder="Contraseña" required>
                    <span class="toggle-password"><i class="fas fa-eye-slash"></i></span>
                </div>

                <button type="submit" class="btn">Ingresar</button>
            </form>
            <a href="#" onclick="showResetPasswordModal()">He olvidado mi contraseña</a>

            <div class="presentacion">
                <img src="imagenes/presentacion.png" alt="" class="fotooo">
            </div>
        </div>
        <div class="image-section">
            <img src="imagenes/classroom.jpg" alt="Niños jugando en un aula">
        </div>
    </div>

    <!-- Modal de recuperación de contraseña -->
    <div id="resetPasswordModal">
        <div id="resetPasswordModalContent">
            <h2>Recupera tu contraseña</h2>
            <p>Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.</p><br>
            <form action="recuperar.php" method="POST">
                <input type="email" id="correo" name="correo" placeholder="Correo electrónico" required>
                <button type="submit" class="recuperación">Enviar enlace de recuperación</button>
            </form>
            <button onclick="closeResetPasswordModal()">Cerrar</button>
        </div>
    </div>

    <script>
        // Función para mostrar el modal de recuperación de contraseña
        function showResetPasswordModal() {
            document.getElementById("resetPasswordModal").style.display = "flex";
        }

        // Función para cerrar el modal
        function closeResetPasswordModal() {
            document.getElementById("resetPasswordModal").style.display = "none";
        }
    </script>

    <script src="scripts.js"></script>
</body>

</html>