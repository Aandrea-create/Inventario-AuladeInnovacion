<?php
$conn = new mysqli("localhost", "root", "", "crud_computadoras");

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Parámetros de búsqueda
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Paginación
$limit = 5; // Número de registros por página
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Construir la consulta SQL
$query = "SELECT * FROM computadoras3 WHERE estado IN ('ACTIVO', 'INACTIVO')";  // Filtrar solo por "ACTIVO" o "INACTIVO"
if ($search) {
    $query .= " AND (codigo LIKE '%$search%' 
                     OR denominacion LIKE '%$search%' 
                     OR marca LIKE '%$search%' 
                     OR estado LIKE '%$search%')";
}

// Obtener el total de resultados para paginación
$total_result = $conn->query($query);
$total_rows = $total_result->num_rows;
$total_pages = ceil($total_rows / $limit);

// Agregar LIMIT y OFFSET para la paginación
$query .= " LIMIT $limit OFFSET $offset";

// Ejecutar consulta con paginación
$result = $conn->query($query);
?>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>CÓDIGO</th>
            <th>DENOMINACIÓN</th>
            <th>MARCA</th>
            <th>ESTADO</th>
            <th>IMAGEN</th>
            <th>ACCIONES</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            $count = $offset + 1; // Para numeración basada en la página
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$count}</td>";
                echo "<td>{$row['codigo']}</td>";
                echo "<td>{$row['denominacion']}</td>";
                echo "<td>{$row['marca']}</td>";
                echo "<td><span class='badge " . ($row['estado'] == 'ACTIVO' ? 'badge-active' : 'badge-inactive') . "'>{$row['estado']}</span></td>";
                echo "<td><a href='uploads/{$row['imagen']}' data-lightbox='gallery' data-title='{$row['denominacion']}'><img src='uploads/{$row['imagen']}' alt='Imagen' class='table-image'></a></td>";
                echo "<td>
                    <a href='view.php?id={$row['id']}' class='btn-action btn-view' title='Ver'><i class='fas fa-eye'></i></a>
                    <a href='update.php?id={$row['id']}' class='btn-action btn-edit' title='Editar'><i class='fas fa-edit'></i></a>
                    <a href='delete.php?id={$row['id']}' class='btn-action btn-delete' title='Eliminar' onclick='return confirm(\"¿Está seguro de eliminar esta computadora?\")'><i class='fas fa-trash'></i></a>
                </td>";
                echo "</tr>";
                $count++;
            }
        } else {
            echo "<tr><td colspan='7'>No se encontraron computadoras</td></tr>";
        }
        ?>
    </tbody>
</table>
