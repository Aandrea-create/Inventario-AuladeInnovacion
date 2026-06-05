<?php
$zip = new ZipArchive();
$zipFile = "talleres.zip"; // Nombre del archivo ZIP

// Rutas de los archivos PDF generados
$pdfFiles = [
    'TALLER1/reporte_computadoras.pdf',
    'TALLER2/reporte_computadoras.pdf',
    'TALLER3/reporte_computadoras.pdf',
    'TALLER4/reporte_computadoras.pdf'
];

// Verifica si los archivos PDF existen
foreach ($pdfFiles as $file) {
    if (!file_exists($file)) {
        die("Error: El archivo $file no existe. Por favor, genera los PDFs antes de intentar descargarlos.");
    }
}

// Abre o crea el archivo ZIP
if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
    // Agrega los PDFs al archivo ZIP
    foreach ($pdfFiles as $file) {
        $zip->addFile($file, basename($file));
    }

    // Cierra el archivo ZIP
    $zip->close();

    // Envía el archivo ZIP para descarga
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename=' . $zipFile);
    header('Content-Length: ' . filesize($zipFile));
    readfile($zipFile);

    // Elimina el archivo ZIP del servidor (opcional)
    unlink($zipFile);
} else {
    echo "Error al crear el archivo ZIP.";
}
?>
