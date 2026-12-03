// Muestra solo la tabla elegida y oculta las demás
function mostrarTabla(id) {
    var destino = document.getElementById(id);
    if (!destino || !destino.classList.contains('contenedor-tabla')) {
        return;
    }

    document.querySelectorAll('.contenedor-tabla').forEach(function (tabla) {
        tabla.classList.add('oculto');
    });
    destino.classList.remove('oculto');

    // Recuerda la tabla elegida en la URL (#empresas): así sobrevive a recargas
    // y a las redirecciones tras crear, editar o eliminar
    history.replaceState(null, '', '#' + id);
}

// Al cargar: la tabla indicada en la URL (#empresas) o, si no hay, la primera disponible
// (si el usuario no puede ver "usuarios", será la de empresas)
document.addEventListener('DOMContentLoaded', function () {
    var deseada = document.getElementById(location.hash.substring(1));
    var primera = document.querySelector('.contenedor-tabla');

    if (deseada && deseada.classList.contains('contenedor-tabla')) {
        mostrarTabla(deseada.id);
    } else if (primera) {
        mostrarTabla(primera.id);
    }
});