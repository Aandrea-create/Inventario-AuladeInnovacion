<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navegador</title>
    <link rel="stylesheet" href="styleimp.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dosis:wght@200..800&display=swap" rel="stylesheet">

</head>

<body>
    <div class="content">
        <div class="opciones-container">
            <link rel="stylesheet" href="styleimp.css">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
            <h1>Bienvenido al Inventario</h1>
            <p>Selecciona una de las opciones:</p>
            <div class="opciones">
            <a href="#" class="opcion" onclick="toggleSeleccion(this)">TALLER 1</a>
    <a href="#" class="opcion" onclick="toggleSeleccion(this)">TALLER 2</a>
    <a href="#" class="opcion" onclick="toggleSeleccion(this)">TALLER 3</a>
    <a href="#" class="opcion" onclick="toggleSeleccion(this)">TALLER 4</a>
    <a href="#" class="opcion" onclick="toggleSeleccion(this)">TODAS</a>
            </div>
        <div class="boton-imprimir">
            <button class="btn-imprimir" onclick="imprimirSeleccionados()">Siguiente</button>
            <button class="btn-pdf" onclick="descargarPDF()">Descargar PDF</button>
        </div>
        <script src="script2.js"></script>


    </div>
</div>

</body>

</html>
