<?php

include '../../../crud/conexiones/db.php'; // Incluye el archivo de conexión

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $usuario = trim($_POST['correo']);
    $contraseña = trim($_POST['contraseña']);

    $conexion = mysqli_connect("localhost", "root", "", "login");

    if (!$conexion) {
        die("Conexión fallida: " . mysqli_connect_error());
    }

    $usuario = mysqli_real_escape_string($conexion, $usuario);
    $contraseña = mysqli_real_escape_string($conexion, $contraseña);

    // Consulta para obtener nombre, correo y rol (descripcion) del usuario
    $consulta = "SELECT usuarios.nombre, usuarios.correo AS correo, cargo.descripcion AS rol, usuarios.id_cargo 
                 FROM usuarios 
                 INNER JOIN cargo ON usuarios.id_cargo = cargo.id 
                 WHERE usuarios.correo = '$usuario' AND usuarios.contraseña = '$contraseña'";

    $resultado = mysqli_query($conexion, $consulta);
    $filas = mysqli_fetch_array($resultado);

    if ($filas) { 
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
        mysqli_close($conexion);
        header("location:index.php");
        exit();
    }

    mysqli_free_result($resultado);
    mysqli_close($conexion);
}
?>
