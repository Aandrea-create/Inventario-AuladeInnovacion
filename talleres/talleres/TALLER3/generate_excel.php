<?php
require 'vendor/autoload.php'; 

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

$conexion = new mysqli('localhost', 'root', '', 'crud_computadoras');

if ($conexion->connect_error) {
    die('Error de conexión: ' . $conexion->connect_error);
}

$sql = "SELECT id, codigo, denominacion, marca, modelo, tipo, color, serie, dimensiones, situacion, estado, observacion, imagen FROM computadoras3 WHERE estado != 'baja'";
$resultado = $conexion->query($sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setCellValue('A2', 'LISTADO DE ITEMS - TALLER 1'); 
$sheet->mergeCells('A2:M2');
$sheet->getStyle('A2')->getFont()->setBold(true)->setSize(16); 
$sheet->getStyle('A2')->getAlignment()->setHorizontal('center'); 
$sheet->getStyle('A2')->getAlignment()->setVertical('center'); 

$sheet->getStyle('A2:M2')->getFill()->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('b98383'); 
$sheet->getStyle('A2:M2')->getFont()->getColor()->setRGB('FFFFFF'); 
$sheet->getRowDimension(2)->setRowHeight(50); 
$sheet->getStyle('A2')->getFont()->setSize(20); 

$drawing = new Drawing();
$drawing->setName('Logo');
$drawing->setDescription('Logo');
$drawing->setPath(__DIR__ . '/imagenes/logo.png'); 
$drawing->setCoordinates('A2'); 
$drawing->setHeight(80); 
$drawing->setOffsetX(20); 
$drawing->setOffsetY(0); 
$drawing->setWorksheet($sheet);

$sheet->setCellValue('A4', 'ID');
$sheet->setCellValue('B4', 'Código');
$sheet->setCellValue('C4', 'Denominación');
$sheet->setCellValue('D4', 'Marca');
$sheet->setCellValue('E4', 'Modelo');
$sheet->setCellValue('F4', 'Tipo');
$sheet->setCellValue('G4', 'Color');
$sheet->setCellValue('H4', 'Serie');
$sheet->setCellValue('I4', 'Dimensiones');
$sheet->setCellValue('J4', 'Situación');
$sheet->setCellValue('K4', 'Estado');
$sheet->setCellValue('L4', 'Observación');
$sheet->setCellValue('M4', 'Imagen');


$sheet->getStyle('A4:M4')->getFont()->setBold(true); 
$sheet->getStyle('A4:M4')->getAlignment()->setHorizontal('center');
$sheet->getStyle('A4:M4')->getFill()->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setRGB('E3E1DD'); 
$sheet->getRowDimension(4)->setRowHeight(20); 


$fila = 5;
while ($computadora = $resultado->fetch_assoc()) {
    $sheet->setCellValue('A' . $fila, $computadora['id']);
    $sheet->setCellValue('B' . $fila, $computadora['codigo']);
    $sheet->setCellValue('C' . $fila, $computadora['denominacion']);
    $sheet->setCellValue('D' . $fila, $computadora['marca']);
    $sheet->setCellValue('E' . $fila, $computadora['modelo']);
    $sheet->setCellValue('F' . $fila, $computadora['tipo']);
    $sheet->setCellValue('G' . $fila, $computadora['color']);
    $sheet->setCellValue('H' . $fila, $computadora['serie']);
    $sheet->setCellValue('I' . $fila, $computadora['dimensiones']);
    $sheet->setCellValue('J' . $fila, $computadora['situacion']);
    $sheet->setCellValue('K' . $fila, $computadora['estado']);
    $sheet->setCellValue('L' . $fila, $computadora['observacion']);
    

    if (!empty($computadora['imagen']) && file_exists(__DIR__ . '/uploads/' . $computadora['imagen'])) {
        $imagen = new Drawing();
        $imagen->setName('Imagen');
        $imagen->setDescription('Imagen');
        $imagen->setPath(__DIR__ . '/uploads/' . $computadora['imagen']);
        $imagen->setHeight(30);
        $imagen->setCoordinates('M' . $fila);
        $imagen->setOffsetX(15); 
        $imagen->setOffsetY(5); 
        $imagen->setWorksheet($sheet);
    } else {
        $sheet->setCellValue('M' . $fila, 'No disponible');
    }

    $sheet->getStyle('A' . $fila . ':M' . $fila)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
    $sheet->getStyle('A' . $fila . ':M' . $fila)->getAlignment()->setVertical('center')->setHorizontal('center');
    $sheet->getRowDimension($fila)->setRowHeight(30); // Alto de fila
    $fila++;
}


$sheet->getStyle('A4:M4')->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);


foreach (range('A', 'M') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="listado_computadoras.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');

$conexion->close();
exit;
?>
