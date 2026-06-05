// Array para almacenar los talleres seleccionados
let talleresSeleccionados = [];

function toggleSeleccion(elemento) {
    // Toggle de la clase 'seleccionado' cuando se hace clic en un taller
    elemento.classList.toggle('seleccionado');

    // Actualizar los talleres seleccionados
    if (elemento.classList.contains('seleccionado')) {
        // Agregar el taller al array si está seleccionado
        talleresSeleccionados.push(elemento.textContent);
    } else {
        // Eliminar el taller del array si se deselecciona
        const index = talleresSeleccionados.indexOf(elemento.textContent);
        if (index > -1) {
            talleresSeleccionados.splice(index, 1);
        }
    }
}

function imprimirSeleccionados() {
    // Verificar si al menos un taller ha sido seleccionado
    if (talleresSeleccionados.length > 0) {
        // Crear el contenido para el PDF
        const talleresTexto = talleresSeleccionados.join(', ');

        // Llamar a la función para generar el PDF e imprimirlo
        generarPDF(talleresTexto);
    } else {
        alert('Por favor selecciona al menos un taller.');
    }
}

function generarPDF(talleresTexto) {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Título del PDF
    doc.setFontSize(16);
    doc.text('Reporte de Talleres Seleccionados', 20, 20);

    // Agregar los talleres seleccionados al PDF
    doc.setFontSize(12);
    doc.text('Talleres seleccionados: ' + talleresTexto, 20, 30);

    // Generar el PDF
    doc.autoPrint();
    doc.output('dataurlnewwindow');  // Abrir el PDF en una nueva ventana del navegador
}
