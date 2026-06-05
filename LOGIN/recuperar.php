<?php
date_default_timezone_set('America/Lima');
session_start();
include '../crud/conexiones/db.php'; // Incluye el archivo de conexión

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require '../email/vendor/autoload.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener el correo ingresado por el usuario
    $usuario = trim($_POST['correo']);

    // Conexión a la base de datos
    $conexion = mysqli_connect("localhost", "root", "", "login");

    if (!$conexion) {
        // Guardar mensaje de error en sesión
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'Conexión fallida: ' . mysqli_connect_error();
        header('Location: index.php');
        exit();
    }

    // Escapar el correo para evitar inyección SQL
    $usuario = mysqli_real_escape_string($conexion, $usuario);

    // Consulta para verificar si el correo existe
    $consulta = "SELECT usuarios.correo FROM usuarios WHERE usuarios.correo = '$usuario'";
    $resultado = mysqli_query($conexion, $consulta);

    if ($filas = mysqli_fetch_assoc($resultado)) {
        // Si el correo existe, generamos un token y actualizamos la base de datos
        $correo_usuario = $filas['correo'];
        $token = bin2hex(random_bytes(32)); // Genera un token seguro
        $token_expira = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        // Actualizar la tabla con el token y su tiempo de expiración
        $update_query = "UPDATE usuarios SET token = '$token', token_expira = '$token_expira' WHERE correo = '$correo_usuario'";
        if (!mysqli_query($conexion, $update_query)) {
            // Guardar mensaje de error en sesión
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = 'Error al actualizar la base de datos: ' . mysqli_error($conexion);
            header('Location: index.php');
            exit();
        }

        // Guardar el token en la sesión
        $_SESSION['token'] = $token;

        // Enviar el correo con PHPMailer
        $mail = new PHPMailer(true);

        try {
            // Configuración de PHPMailer
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'i.e.comercio2005@gmail.com';  // Tu correo
            $mail->Password = 'jstg vvtj dxjw yfle';       // Tu contraseña o contraseña de aplicación
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Remitente y destinatario
            $mail->setFrom('antoni73636490@gmail.com', 'COMERCIO');
            $mail->addAddress($correo_usuario, 'Usuario');  // Enviar al correo del usuario

            // Contenido del correo
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->Subject = 'Recuperación de Contraseña';
            $mail->Body = '
    <div style="font-family: Arial, sans-serif; color: #333; line-height: 1.5; max-width: 600px; margin: 0 auto; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">
        <div style="text-align: center;">
        <img src="http://localhost/inventario-comercio2/imagenes/logo.png" alt="Logo" style="max-width: 100px; margin-bottom: 20px;">
        </div>
        <h2 style="color: #830001; text-align: center;">Restablecer tu contraseña</h2>
        <p>Hola,</p>
        <p>Hemos recibido una solicitud para restablecer tu contraseña. Si no fuiste tú, puedes ignorar este mensaje y tu cuenta no será afectada.</p>
        <p style="text-align: center;">
            <a href="http://localhost/COMERCIOFINAL/LOGIN/reset_password.php" 
               style="display: inline-block; background-color: #830001; color: white; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-size: 16px;">
               Restablecer contraseña
            </a>
        </p>
        <p>Este enlace es válido por 1 hora desde que solicitaste el restablecimiento.</p>
        <hr style="border: none; border-top: 1px solid #ddd; margin: 20px 0;">
        <p style="font-size: 12px; color: #777; text-align: center;">Si tienes problemas para hacer clic en el botón, copia y pega el siguiente enlace en tu navegador:</p>
        <p style="font-size: 12px; color: #830001; word-wrap: break-word; text-align: center;">
            <a href="http://localhost/COMERCIOFINAL/LOGIN/reset_password.php" style="color: #830001;">http://localhost/inventario-comercio2/LOGIN/reset_password.php</a>
        </p>
        <div style="text-align: center; margin-top: 20px;">
            <p style="font-size: 14px; color: #777;">I.E.E “ANDRÉS AVELINO CÁCERES” - CHINCHA”</p>
        </div>
    </div>';

            // Enviar correo
            $mail->send();

            // Guardar mensaje de éxito en sesión
            $_SESSION['alert_type'] = 'success';
            $_SESSION['alert_message'] = 'Enlace enviado correctamente. Revisa tu correo para restablecer la contraseña.';
            header('Location: index.php');
            exit();

        } catch (Exception $e) {
            // Guardar mensaje de error en sesión
            $_SESSION['alert_type'] = 'error';
            $_SESSION['alert_message'] = 'Hubo un problema al enviar el correo. Intenta nuevamente: ' . $e->getMessage();
            header('Location: index.php');
            exit();
        }
    } else {
        // Guardar mensaje de error en sesión cuando el correo no se encuentra
        $_SESSION['alert_type'] = 'error';
        $_SESSION['alert_message'] = 'El correo no está registrado en nuestra base de datos.';
        header('Location: index.php');
        exit();
    }

    mysqli_free_result($resultado);
    mysqli_close($conexion);
}
?>
