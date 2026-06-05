<?php
session_start();

// Verifica si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: ../LOGIN/index.php"); // Redirige al login si no está logueado
    exit();
}

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'login');
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Obtén el correo del usuario desde la sesión
$correo = $_SESSION['usuario'];  // Asume que 'usuario' en la sesión es el correo

// Consulta para obtener el avatar del usuario
$query = "SELECT avatar FROM usuarios WHERE correo = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("s", $correo); // El parámetro 's' indica que se pasa un string
$stmt->execute();
$stmt->bind_result($avatar);  // Bind para obtener el valor de 'avatar'
$stmt->fetch();  // Ejecuta la consulta y obtiene el valor
$stmt->close();
$conexion->close();

// Si no se encuentra avatar, usar una imagen por defecto
if (!empty($avatar)) {
    // Verifica si el valor ya contiene 'uploads/'
    if (strpos($avatar, 'uploads/') === false) {
        $avatar = 'uploads/' . $avatar;  // Concatenamos la ruta de la carpeta "uploads/"
    }
} else {
    $avatar = 'img/perfil.png';  // Imagen por defecto si no hay avatar en la base de datos
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navegador</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dosis:wght@200..800&display=swap" rel="stylesheet">
</head>
<style>
    @media screen and (max-width: 1370px){
    .user-info{
        font-size: 80%;
        padding: 0;
    }
    .nav-links a{
        padding: 3px 1px;
    }
    .sidebar{
        width: 210px;
    }
    .link-text{
        font-size: 15px;
    }
    .section-text{
        font-size: 13px;
    }

}
</style>
<body>

    <header>
        <div class="header-content">
            <div class="logo">
                <img src="img/logo.png" alt="Logo">
            </div>
            <div class="titulo">
                INVENTARIO - ANDRÉS AVELINO CÁCERES
            </div>
        </div>
        <a href="#" class="logout" onclick="confirmarCierreSesion(event)">
            CERRAR SESIÓN <i class="bi bi-box-arrow-right"></i>
        </a>
    </header>

    <div class="sidebar">
        <button class="toggle-btn" onclick="toggleSidebar()">
            <span class="hamburger-icon"><i class="bi bi-list"></i></span>
            <span class="close-icon"><i class="bi bi-x"></i></span>
        </button>
        <div class="user-info">
            <img src="<?php echo htmlspecialchars($avatar); ?>" alt="User Avatar" class="user-avatar">
            <div>
                <h3 class="user-text"><?php echo htmlspecialchars($_SESSION['rol']); ?></h3>
                <p class="user-text"><?php echo htmlspecialchars($_SESSION['nombre']); ?></p>
                <p class="user-text"><?php echo htmlspecialchars($_SESSION['correo']); ?></p>
            </div>
        </div>

        <hr>

        <ul class="nav-links">
            <li><span class="section-text">NAVEGACIÓN PRINCIPAL</span></li>
            <li><a href="#" onclick="loadIframeContent('usuario/panel/index.php')"><i class="bi bi-house"></i><span
                        class="link-text">Panel Inicial</span></a></li>
            <hr>
            <li><a href="#" onclick="loadIframeContent('usuario/taller1/index.php')"><i class="bi bi-tools"></i><span
                        class="link-text">Taller 1</span></a></li>
            <li><a href="#" onclick="loadIframeContent('usuario/taller2/index.php')"><i class="bi bi-tools"></i><span
                        class="link-text">Taller 2</span></a></li>
            <li><a href="#" onclick="loadIframeContent('usuario/taller3/index.php')"><i class="bi bi-tools"></i><span
                        class="link-text">Taller 3</span></a></li>
            <li><a href="#" onclick="loadIframeContent('usuario/taller4/index.php')"><i class="bi bi-tools"></i><span
                        class="link-text">Taller 4</span></a></li>
            <hr>
            <li><a href="#" onclick="loadIframeContent('impresion.php')"><i class="bi bi-printer"></i><span
                        class="link-text">Imprimir</span></a></li>
            <li><a href="#" onclick="loadIframeContent('usuario/crud/inicio.php')"><i class="bi bi-door-open"></i><span
                        class="link-text">Acceso</span></a></li>
        </ul>
    </div>
    <div class="content-container" style="height: 90vh; overflow: hidden; padding: 0; margin: 0; top: 1000%">
        <div class="content" style="height: 100%; padding: 0; margin: 0;">
            <iframe id="content-iframe" src="usuario/panel/index.php" frameborder="0"
                style="width: 100%; height: 100%; border: none;"></iframe>
        </div>
    </div>


    <script>
        function loadIframeContent(url) {
            document.getElementById('content-iframe').src = url;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmarCierreSesion() {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡Tu sesión se cerrará y serás redirigido!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, cerrar sesión',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirige al archivo que destruye la sesión
            window.location.href = "../LOGIN/logout.php";
        }
    });
}
</script>


    <script src="script.js"></script>

</body>

</html>