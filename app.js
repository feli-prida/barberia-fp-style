// --- FUNCIONES DEL CARRITO (index.html) ---

function agregarAlCarrito(servicio, precio) {
    // Guardamos la selección en localStorage para que no se pierda al cambiar de página
    const turnoData = {
        servicio: servicio,
        precio: precio
    };
    localStorage.setItem('turnoBarberia', JSON.stringify(turnoData));
    
    actualizarVistaCarrito();
}

function vaciarCarrito() {
    localStorage.removeItem('turnoBarberia');
    actualizarVistaCarrito();
}

function actualizarVistaCarrito() {
    const barra = document.getElementById('carrito-barra');
    if (!barra) return; // Si no estamos en index.html, sale de la función

    const datosGuardados = JSON.parse(localStorage.getItem('turnoBarberia'));

    if (datosGuardados) {
        document.getElementById('carrito-detalle').textContent = `Servicio: ${datosGuardados.servicio}`;
        document.getElementById('carrito-total').textContent = `Total: $${datosGuardados.precio.toLocaleString('es-AR')}`;
        barra.classList.remove('oculto');
    } else {
        barra.classList.add('oculto');
    }
}

// --- FUNCIONES DE RESERVA (reserva.html) ---

document.addEventListener('DOMContentLoaded', () => {
    // 1. Si estamos en index.html, revisamos si ya había algo en el carrito
    actualizarVistaCarrito();

    // 2. Si estamos en reserva.html, cargamos los datos y generamos los horarios
    const formReserva = document.getElementById('form-reserva');
    if (formReserva) {
        const datosGuardados = JSON.parse(localStorage.getItem('turnoBarberia'));

        // Si entró directo a reserva.html sin elegir servicio, lo mandamos al inicio
        if (!datosGuardados) {
            alert('Primero tenés que elegir un servicio.');
            window.location.href = 'index.html';
            return;
        }

        // Mostrar resumen en pantalla y llenar los inputs ocultos para PHP
        document.getElementById('resumen-servicio').textContent = `Servicio: ${datosGuardados.servicio}`;
        document.getElementById('resumen-precio').textContent = `Total: $${datosGuardados.precio.toLocaleString('es-AR')}`;
        document.getElementById('input-servicio').value = datosGuardados.servicio;
        document.getElementById('input-precio').value = datosGuardados.precio;

        // Generar horarios de 10:00 a 20:00 (cada 1 hora)
        const contenedorHorarios = document.getElementById('contenedor-horarios');
        for (let hora = 10; hora <= 20; hora++) {
            const horaFormateada = `${hora}:00`;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'casilla';
            btn.textContent = horaFormateada;
            btn.dataset.valor = horaFormateada;
            contenedorHorarios.appendChild(btn);
        }

        // Lógica para marcar las casillas de DÍAS
        configurarSeleccionCasillas('contenedor-dias', 'input-dia');

        // Lógica para marcar las casillas de HORARIOS
        configurarSeleccionCasillas('contenedor-horarios', 'input-hora');

        // Validar antes de enviar al PHP que haya elegido día y hora
        formReserva.addEventListener('submit', (e) => {
            const diaElegido = document.getElementById('input-dia').value;
            const horaElegida = document.getElementById('input-hora').value;

            if (!diaElegido || !horaElegida) {
                e.preventDefault(); // Frena el envío
                alert('Por favor, seleccioná un día y un horario antes de confirmar.');
            } else {
                // Limpiamos el carrito porque ya se está procesando la reserva
                localStorage.removeItem('turnoBarberia');
            }
        });
    }
});

// Función auxiliar para manejar el clic en las casillas
function configurarSeleccionCasillas(idContenedor, idInputOculto) {
    const contenedor = document.getElementById(idContenedor);
    const inputOculto = document.getElementById(idInputOculto);

    contenedor.addEventListener('click', (e) => {
        if (e.target.classList.contains('casilla')) {
            // Sacar la clase 'seleccionada' de todos los botones del grupo
            const botones = contenedor.querySelectorAll('.casilla');
            botones.forEach(b => b.classList.remove('seleccionada'));

            // Marcar el botón clickeado y guardar su valor en el input oculto
            e.target.classList.add('seleccionada');
            inputOculto.value = e.target.dataset.valor;
        }
    });
}