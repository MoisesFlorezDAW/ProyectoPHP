// Muestra solo la tabla elegida y oculta las demás
function mostrarTabla(id) {
    document.querySelectorAll('.contenedor-tabla').forEach(function (tabla) {
        tabla.classList.add('oculto');
    });

    var destino = document.getElementById(id);
    if (destino) {
        destino.classList.remove('oculto');
    }
}

// Al cargar, se enseña la primera tabla disponible
// (si el usuario no puede ver "usuarios", será la de empresas)
document.addEventListener('DOMContentLoaded', function () {
    var primera = document.querySelector('.contenedor-tabla');
    if (primera) {
        mostrarTabla(primera.id);
    }
});