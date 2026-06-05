// Contenidos de cada taller
const contenidosTalleres = {
    'TALLER 1': 'Contenido del Taller 1: Este taller trata sobre temas introductorios y básicos.',
    'TALLER 2': 'Contenido del Taller 2: Este taller incluye conceptos intermedios.',
    'TALLER 3': 'Contenido del Taller 3: Este taller abarca temas avanzados.',
    'TALLER 4': 'Contenido del Taller 4: Este taller trata sobre la aplicación práctica.',
};

// Alterna la selección de una sola opción
function toggleSeleccion(elemento) {
    // Deselecciona todos los talleres primero
    document.querySelectorAll('.opcion').forEach(opcion => {
        opcion.classList.remove('seleccionada');
    });

    // Marca el elemento seleccionado
    elemento.classList.add('seleccionada');
}

// Función para descargar el PDF correspondiente al taller seleccionado
function descargarPDF() {
    // Obtener las opciones seleccionadas
    const seleccionados = Array.from(document.querySelectorAll('.opcion.seleccionada'))
        .map(opcion => opcion.textContent.trim());

    // Validar si se ha seleccionado al menos un taller
    if (seleccionados.length === 0) {
        alert('Por favor, selecciona un taller para descargar el PDF.');
        return;
    }

    // Verificar si "TODAS" está seleccionada
    if (seleccionados.includes('TODAS')) {
        // Descargar los PDFs de todos los talleres
        const talleres = ['TALLER 1', 'TALLER 2', 'TALLER 3', 'TALLER 4'];

        talleres.forEach(taller => {
            const ruta = `talleres/${taller.toLowerCase().replace(/\s+/g, '')}/generate_pdf.php`; // Corregir interpolación
            const link = document.createElement('a');
            link.href = ruta;
            link.download = `${taller}.pdf`; // Corregir interpolación
            document.body.appendChild(link); // Agrega temporalmente el link al DOM
            link.click();
            document.body.removeChild(link); // Elimina el link del DOM
        });

        return;
    }

    // Descargar solo el taller seleccionado
    if (seleccionados.length > 1) {
        alert('Por favor, selecciona solo un taller para descargar.');
        return;
    }

    const tallerSeleccionado = seleccionados[0];
    const ruta = `talleres/${tallerSeleccionado.toLowerCase().replace(/\s+/g, '')}/generate_pdf.php`; // Corregir interpolación
    window.location.href = ruta;
}

// Función para imprimir el PDF correspondiente al taller seleccionado
function imprimirSeleccionados() {
    const seleccionados = Array.from(document.querySelectorAll('.opcion.seleccionada'))
        .map(opcion => opcion.textContent.trim());

    // Validar si se ha seleccionado al menos un taller
    if (seleccionados.length === 0) {
        alert('Por favor, selecciona un taller para imprimir.');
        return;
    }

    // Verificar si "TODAS" está seleccionada
    if (seleccionados.includes('TODAS')) {
        alert('La opción "TODAS" no está disponible para imprimir. Selecciona un taller específico.');
        return;
    }

    // Imprimir solo el taller seleccionado
    if (seleccionados.length > 1) {
        alert('Por favor, selecciona solo un taller para imprimir.');
        return;
    }

    const tallerSeleccionado = seleccionados[0];

    // Crear la URL dinámica del archivo PDF
    //const ruta = `generate_pdf.php?taller=${encodeURIComponent(tallerSeleccionado)}`; // Corregir interpolación
    const ruta = `talleres/${tallerSeleccionado.toLowerCase().replace(/\s+/g, '')}/generate_pdf.php?opcion=I`; // Corregir interpolación


    // Abrir una ventana emergente
    const ventana = window.open('', '_blank', 'width=800,height=600');

    // Esperar a que la ventana se haya abierto completamente
    ventana.document.write('<html><head><title>Vista previa de impresión</title></head><body>');
    ventana.document.write('<h1>Vista previa del PDF del Taller Seleccionado</h1>');


    // Crear un visor de PDF con iframe
    ventana.document.write('<iframe src="' + ruta + '" width="100%" height="100%" style="border: none;"></iframe>');
    ventana.document.write('</body></html>');
    ventana.document.close();

    // Esperar a que el PDF se cargue y luego abrir el cuadro de impresión
    ventana.onload = function () {
        //ventana.print();
    };
}
