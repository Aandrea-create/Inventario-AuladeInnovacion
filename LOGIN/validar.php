<?php
session_start(); 
include '../crud/conexiones/db.php'; // Incluye el archivo de conexión

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $usuario = trim($_POST['correo']);
    $contraseña = trim($_POST['contraseña']);

    $conexion = mysqli_connect("localhost", "root", "", "login");

    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    $usuario = mysqli_real_escape_string($conexion, $usuario);

    // Consulta para obtener el usuario y su contraseña encriptada
    $consulta = "SELECT usuarios.nombre, usuarios.correo AS correo, usuarios.contraseña AS contraseña_hashed, cargo.descripcion AS rol, usuarios.id_cargo 
                 FROM usuarios 
                 INNER JOIN cargo ON usuarios.id_cargo = cargo.id 
                 WHERE usuarios.correo = '$usuario'";

    $resultado = mysqli_query($conexion, $consulta);

    if ($filas = mysqli_fetch_assoc($resultado)) {
        // Verificar la contraseña encriptada
        if (password_verify($contraseña, $filas['contraseña_hashed'])) {
            // Guardamos los datos en la sesión
            $_SESSION['usuario'] = $usuario;
            $_SESSION['nombre'] = $filas['nombre'];
            $_SESSION['correo'] = $filas['correo'];
            $_SESSION['rol'] = $filas['rol'];

            // Redirecciona al área de acuerdo al rol
            if ($filas['id_cargo'] == 1) { 
                header("location:../talleres/index.php");
                exit();
            } else if ($filas['id_cargo'] == 2) { 
                header("location:../talleres/usuario.php");
                exit();
            }
        } else {
            $_SESSION['error'] = 'Usuario o contraseña incorrectos';
        }
    } else {
        $_SESSION['error'] = 'Usuario o contraseña incorrectos';
    }

    mysqli_free_result($resultado);
    mysqli_close($conexion);
    header("location:index.php");
    exit();
}
?>
