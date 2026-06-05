<?php
// Incluir conexión a la base de datos
include 'conexion.php';

header('Content-Type: application/json');

// Obtener datos JSON de la solicitud
$data = json_decode(file_get_contents('php://input'), true);

// Verificar si los datos necesarios están presentes
if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode(['success' => false, 'message' => 'JSON inválido']);
    exit;
}

if (isset($data['id'], $data['taller'], $data['estado'])) {
    $id = (int)$data['id'];
    $taller = htmlspecialchars($data['taller']); // Validación de entrada
    $estado = $data['estado'] === "ACTIVO" ? "ACTIVO" : "INACTIVO"; // Validación de estado

    // Definir la tabla según el taller
    $tabla = '';
    switch ($taller) {
        case 'Taller 01':
            $tabla = 'computadoras';
            break;
        case 'Taller 02':
            $tabla = 'computadoras2';
            break;
        case 'Taller 03':
            $tabla = 'computadoras3';
            break;
        case 'Taller 04':
            $tabla = 'computadoras4';
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Taller inválido']);
            exit;
    }

    // Verificar que la tabla sea válida
    $validTables = ['computadoras', 'computadoras2', 'computadoras3', 'computadoras4'];
    if (!in_array($tabla, $validTables)) {
        echo json_encode(['success' => false, 'message' => 'Tabla no válida']);
        exit;
    }

    // Actualizar el estado en la base de datos
    try {
        $sql = "UPDATE $tabla SET estado = :estado WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':estado', $estado);
        $stmt->bindParam(':id', $id);

        // Ejecutar la consulta y verificar si fue exitosa
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Estado actualizado correctamente',
                'data' => [
                    'id' => $id,
                    'taller' => $taller,
                    'estado' => $estado
                ]
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al ejecutar la consulta']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
}
