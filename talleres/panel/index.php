<?php
session_start(); // Asegúrate de llamar a session_start() al inicio

// Verificar si hay un usuario autenticado y asignar su nombre
if (isset($_SESSION['nombre'])) {
    $nombre = $_SESSION['nombre'];  // Asignar el nombre del usuario
} else {
    $nombre = 'Visitante';  // Si no está autenticado, mostrar "Visitante"
}

// Conexión principal (computadoras)
include 'conexion.php';

// Conexión secundaria (login)
include 'conexion_login.php';

// Función para obtener datos de las tablas de computadoras
function obtenerDatos($pdo, $tabla)
{
    $sql = "SELECT id, codigo, denominacion, marca, estado, imagen FROM $tabla";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Datos de los talleres
$taller_01 = obtenerDatos($pdo, 'computadoras');
$taller_02 = obtenerDatos($pdo, 'computadoras2');
$taller_03 = obtenerDatos($pdo, 'computadoras3');
$taller_04 = obtenerDatos($pdo, 'computadoras4');
$tallerUrls = [
    'Taller 01' => '../talleres/TALLER1/index.php',
    'Taller 02' => '../talleres/TALLER2/index.php',
    'Taller 03' => '../talleres/TALLER3/index.php',
    'Taller 04' => '../talleres/TALLER4/index.php',
];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Talleres de Cómputo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <!-- Ventana emergente de bienvenida -->
    <div id="modalBienvenida" class="modal fade" tabindex="-1" aria-labelledby="bienvenidaLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="bienvenidaLabel">¡Bienvenido!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center">
                    <!-- Mostrar el nombre del usuario -->
                    <h4>Hola, <?= htmlspecialchars($nombre) ?> 😊</h4>
                    <p>¡Esperamos que tengas un excelente día! Recuerda siempre dar lo mejor de ti. 🌟</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger2" data-bs-dismiss="modal">¡Gracias!</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenido de la página -->
    <div class="container mt-4">
        <h1 class="text-center mb-4">TALLERES DE CÓMPUTO</h1>
        <div class="row">
            <?php
            $talleres = [
                ['nombre' => 'Taller 01', 'datos' => $taller_01],
                ['nombre' => 'Taller 02', 'datos' => $taller_02],
                ['nombre' => 'Taller 03', 'datos' => $taller_03],
                ['nombre' => 'Taller 04', 'datos' => $taller_04]
            ];

            foreach ($talleres as $taller):
                ?>
                <div class="col-md-6 col-lg-6 mb-3">
                    <div class="card shadow">
                        <div class="card-header bg-primary text-white"><?= htmlspecialchars($taller['nombre']) ?></div>
                        <div class="card-body">
                            <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Código</th>
                                            <th>Denominación</th>
                                            <th>Marca</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($taller['datos'] as $fila): ?>
                                            <?php if (in_array($fila['estado'], ['ACTIVO', 'INACTIVO'])): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($fila['id']) ?></td>
                                                    <td><?= htmlspecialchars($fila['codigo']) ?></td>
                                                    <td><?= htmlspecialchars($fila['denominacion']) ?></td>
                                                    <td><?= htmlspecialchars($fila['marca']) ?></td>
                                                    <td>
                                                        <button
                                                            class="btn btn-sm btn-estado <?= $fila['estado'] === 'ACTIVO' ? 'btn-success' : 'btn-danger' ?>"
                                                            onclick="cambiarEstado(<?= $fila['id'] ?>, '<?= $taller['nombre'] ?>')"
                                                            data-estado="<?= $fila['estado'] ?>">
                                                            <?= $fila['estado'] === 'ACTIVO' ? '🟢 Activado' : '🔴 Desactivado' ?>
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            <a href="<?= $tallerUrls[$taller['nombre']] ?>" class="btn btn-info btn-sm mt-2 w-100">Ver
                                más</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mostrar el modal de bienvenida al cargar la página
        const modalBienvenida = new bootstrap.Modal(document.getElementById('modalBienvenida'));
        modalBienvenida.show();
    </script>
    <script src="acciones.js"></script>
</body>

</html>