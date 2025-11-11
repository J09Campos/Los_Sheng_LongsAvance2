
// Para controlar el comportamineto hacia atras

window.onload = function() {
    if (window.history && window.history.pushState) {
        window.history.pushState(null, null, window.location.href);
        window.onpopstate = function() {
            // Si la sesión expira, PHP se encargará de redirigir
            window.location.reload(); // recarga la página y PHP decide
        };
    }
};

// Para Controlar el Tiempo de Inactividad

const tiempoInactividadSegundos = 300; 

// Convertir a milisegundos para setTimeout
const tiempoInactividad = tiempoInactividadSegundos * 1000;

let temporizador;

// Función para Reiniciar el contador cuando hay actividad del usuario

function reiniciarTemporizador() {
    clearTimeout(temporizador);
    temporizador = setTimeout(mostrarModalExpiracion, tiempoInactividad);
}

// Función para Mostrar el modal

function mostrarModalExpiracion() {
    $('#sessionExpiredModal').modal('show');
}

//  Función Redirigir al login cuando el usuario confirma

document.addEventListener('DOMContentLoaded', function() {
    const botonRedirect = document.getElementById('redirectLoginBtn');
    if (botonRedirect) {
        botonRedirect.addEventListener('click', function() {
            window.location.href = 'Login.php?expired=1';
        });
    }

    // Detecta la actividad del usuario según esas acciones

    ['mousemove', 'keypress', 'click', 'scroll', 'touchstart'].forEach(evento => {
        window.addEventListener(evento, reiniciarTemporizador);
    });

    // Inicia el conteo al cargar

    reiniciarTemporizador();
});