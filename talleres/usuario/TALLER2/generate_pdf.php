<?php
require_once('../TCPDF-main/tcpdf.php');

$conn = new mysqli("localhost", "root", "", "crud_computadoras");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

date_default_timezone_set('America/Lima');

$pdf = new TCPDF('L', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Inventario de Computadoras');
$pdf->SetTitle('Reporte de Computadoras - Inventario');
$pdf->SetSubject('Reporte de Inventario');
$pdf->SetKeywords('TCPDF, PDF, computadoras, inventario, reporte');

$pdf->SetMargins(10, 10, 10);
$pdf->SetHeaderMargin(10);
$pdf->SetFooterMargin(10);

$pdf->AddPage();

$pdf->SetFont('helvetica', 'B', 16);

$pdf->Cell(0, 10, 'REPORTE DE COMPUTADORAS - INVENTARIO', 0, 1, 'C');

$fechaHora = date('d/m/Y H:i:s');
$pdf->SetFont('helvetica', '', 10);
$pdf->Cell(0, 10, 'Fecha y hora de generación: ' . $fechaHora, 0, 1, 'C');

$pdf->Ln(5);

$pdf->Image('logo.jpg', 260, $pdf->GetY() - 23, 22, '', 'JPG', '', 'T', false, 280, '', false, false, 0, false, false, false);

$pdf->Ln(30);

$html = '<style>
    .table-header {
        background-color: #d9d9d9;
        font-weight: bold;
        text-align: center;
        vertical-align: middle;
    }
    .table-row {
        text-align: center;
        vertical-align: middle;
    }
    .table-image {
        width: 100px;
        height: 80px;
        object-fit: cover;
    }
    td, th {
        vertical-align: middle;
    }
</style>
<table border="1" cellpadding="4" cellspacing="0">
    <thead>
        <tr class="table-header">
            <th width="19px">ID</th>
            <th width="50px">Código</th>
            <th width="80px">Denominación</th>
            <th width="60px">Marca</th>
            <th width="60px">Modelo</th>
            <th width="48px">Tipo</th>
            <th width="50px">Color</th>
            <th width="50px">Serie</th>
            <th width="70px">Dimensiones</th>
            <th width="55px">Situación</th>
            <th width="50px">Estado</th>
            <th width="100px">Observación</th>
            <th width="100px">Imagen</th>
        </tr>
    </thead>
    <tbody>';

$sql = "SELECT * FROM computadoras2";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    $html .= '<tr class="table-row">
        <td width="19px">' . $row['id'] . '</td>
        <td width="50px">' . $row['codigo'] . '</td>
        <td width="80px">' . $row['denominacion'] . '</td>
        <td width="60px">' . $row['marca'] . '</td>
        <td width="60px">' . $row['modelo'] . '</td>
        <td width="48px">' . $row['tipo'] . '</td>
        <td width="50px">' . $row['color'] . '</td>
        <td width="50px">' . $row['serie'] . '</td>
        <td width="70px">' . $row['dimensiones'] . '</td>
        <td width="55px">' . $row['situacion'] . '</td>
        <td width="50px">' . $row['estado'] . '</td>
        <td width="100px">' . $row['observacion'] . '</td>
        <td width="100px"><img src="uploads/' . $row['imagen'] . '" class="table-image" /></td>
    </tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, true, false, '');

if ($_SERVER['REQUEST_METHOD'] == 'GET'){
    if (isset($_GET['opcion'])) {
        $pdf->Output('reporte_computadoras.pdf', $_GET['opcion'] );
    }
    else {
        $pdf->Output('reporte_computadoras.pdf', 'D');
        }
}
?>
