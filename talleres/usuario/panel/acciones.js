function cambiarEstado(id, taller) {
    const boton = document.querySelector(`[onclick="cambiarEstado(${id}, '${taller}')"]`);
    const estadoActual = boton.getAttribute('data-estado');
    const nuevoEstado = estadoActual === "ACTIVO" ? "INACTIVO" : "ACTIVO";

    // Cambiar visualmente el estado inmediatamente
    boton.setAttribute('data-estado', nuevoEstado);
    boton.textContent = nuevoEstado === "ACTIVO" ? "🟢 Activado" : "🔴 Desactivado";
    boton.style.backgroundColor = nuevoEstado === "ACTIVO" ? "#28a745" : "#dc3545";

    // Enviar solicitud AJAX para actualizar en el servidor
    fetch('cambiar_estado.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id, taller, estado: nuevoEstado })
    })
    .then(response => response.json())
    .then(data => {
        if (!data.success) {
            alert('Error al actualizar el estado en la base de datos.');
            // Revertir el cambio visual en caso de error
            boton.setAttribute('data-estado', estadoActual);
            boton.textContent = estadoActual === "ACTIVO" ? "🟢 Activado" : "🔴 Desactivado";
            boton.style.backgroundColor = estadoActual === "ACTIVO" ? "#28a745" : "#dc3545";
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Ocurrió un error al actualizar el estado.');
    });
}
