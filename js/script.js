document.addEventListener('DOMContentLoaded', function () {

    // ---- Validación del formulario de contacto (lado cliente) ----
    const formContacto = document.getElementById('formContacto');
    if (formContacto) {
        formContacto.addEventListener('submit', function (e) {
            let valido = true;
            const campos = formContacto.querySelectorAll('[required]');

            campos.forEach(function (campo) {
                if (!campo.value.trim()) {
                    campo.classList.add('is-invalid');
                    valido = false;
                } else {
                    campo.classList.remove('is-invalid');
                }
            });

            const correo = document.getElementById('correo');
            if (correo && correo.value.trim()) {
                const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!regexCorreo.test(correo.value.trim())) {
                    correo.classList.add('is-invalid');
                    valido = false;
                }
            }

            if (!valido) {
                e.preventDefault();
            }
        });
    }

    // ---- Contador de caracteres del comentario ----
    const comentario = document.getElementById('comentario');
    const contador = document.getElementById('contadorComentario');
    if (comentario && contador) {
        const max = comentario.getAttribute('maxlength') || 500;
        const actualizarContador = () => {
            contador.textContent = comentario.value.length + ' / ' + max;
        };
        comentario.addEventListener('input', actualizarContador);
        actualizarContador();
    }

    // ---- Filtro en vivo de la tabla de libros (además del filtro GET del servidor) ----
    const buscadorLibros = document.getElementById('buscadorLibros');
    const filasLibros = document.querySelectorAll('.fila-libro');
    if (buscadorLibros && filasLibros.length) {
        buscadorLibros.addEventListener('keyup', function () {
            const texto = buscadorLibros.value.toLowerCase();
            filasLibros.forEach(function (fila) {
                const contenido = fila.textContent.toLowerCase();
                fila.style.display = contenido.includes(texto) ? '' : 'none';
            });
        });
    }

    // ---- Activar tooltips de Bootstrap, si existen ----
    const tooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltips.forEach(function (el) {
        new bootstrap.Tooltip(el);
    });
});
