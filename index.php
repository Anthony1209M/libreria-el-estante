<?php
require_once 'config/conexion.php';
$tituloPagina = 'Inicio';

require_once 'includes/header.php';
?>

<section class="seccion" style="padding-top: 5rem; padding-bottom: 5rem;">
    <div class="container">
        <div class="text-center mb-5">
            <p class="text-uppercase small mb-2" style="letter-spacing:.15em; color: var(--oro-suave);">Librería online</p>
            <h1>¿Qué quieres explorar?</h1>
            <p class="lead mt-3">Elige por dónde empezar.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <a href="libros.php" class="text-decoration-none">
                    <div class="tarjeta-libro p-5 h-100 text-center">
                        <i class="bi bi-journal-bookmark" style="font-size: 4rem; color: var(--oro-suave);"></i>
                        <h2 class="mt-4 mb-3">Libros</h2>
                        <p class="mb-0">Explora todos los títulos disponibles, filtra por tipo y revisa precios y editoriales.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-5">
                <a href="autores.php" class="text-decoration-none">
                    <div class="tarjeta-libro p-5 h-100 text-center">
                        <i class="bi bi-person-lines-fill" style="font-size: 4rem; color: var(--oro-suave);"></i>
                        <h2 class="mt-4 mb-3">Autores</h2>
                        <p class="mb-0">Conoce a las personas detrás de cada historia y mira qué títulos han escrito.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>