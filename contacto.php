<?php
require_once 'config/conexion.php';
$tituloPagina = 'Contacto';

$mensaje = '';
$tipoMensaje = ''; // 'exito' | 'error'

// ---- Procesar el envío del formulario (POST) ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre     = trim($_POST['nombre'] ?? '');
    $correo     = trim($_POST['correo'] ?? '');
    $asunto     = trim($_POST['asunto'] ?? '');
    $comentario = trim($_POST['comentario'] ?? '');

    if ($nombre === '' || $correo === '' || $asunto === '' || $comentario === '') {
        $mensaje = 'Por favor completa todos los campos antes de enviar.';
        $tipoMensaje = 'error';
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = 'El correo electrónico ingresado no es válido.';
        $tipoMensaje = 'error';
    } else {
        try {
            $sql = "INSERT INTO contacto (fecha, nombre, correo, asunto, comentario)
                    VALUES (:fecha, :nombre, :correo, :asunto, :comentario)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':fecha'      => date('Y-m-d H:i:s'),
                ':nombre'     => $nombre,
                ':correo'     => $correo,
                ':asunto'     => $asunto,
                ':comentario' => $comentario,
            ]);

            $mensaje = '¡Gracias, ' . htmlspecialchars($nombre) . '! Tu mensaje fue enviado correctamente.';
            $tipoMensaje = 'exito';

            // Limpiar los campos tras un envío exitoso
            $nombre = $correo = $asunto = $comentario = '';
        } catch (PDOException $e) {
            $mensaje = 'Ocurrió un error al guardar tu mensaje. Intenta nuevamente.';
            $tipoMensaje = 'error';
        }
    }
}

require_once 'includes/header.php';
?>

<section class="seccion">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="titulo-seccion text-center">Contáctanos</h1>
                <p class="subtitulo-seccion text-center">¿Tienes dudas, sugerencias o comentarios? Escríbenos.</p>

                <?php if ($mensaje !== ''): ?>
                    <div class="alert alert-<?php echo $tipoMensaje === 'exito' ? 'success' : 'danger'; ?>">
                        <?php echo $mensaje; // ya viene con htmlspecialchars donde aplica ?>
                    </div>
                <?php endif; ?>

                <div class="tarjeta-formulario">
                    <form method="POST" action="contacto.php" id="formContacto" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required
                                       value="<?php echo htmlspecialchars($nombre ?? ''); ?>">
                                <div class="invalid-feedback">Ingresa tu nombre.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="correo" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo" required
                                       value="<?php echo htmlspecialchars($correo ?? ''); ?>">
                                <div class="invalid-feedback">Ingresa un correo válido.</div>
                            </div>
                            <div class="col-12">
                                <label for="asunto" class="form-label">Asunto</label>
                                <input type="text" class="form-control" id="asunto" name="asunto" required
                                       value="<?php echo htmlspecialchars($asunto ?? ''); ?>">
                                <div class="invalid-feedback">Ingresa el asunto de tu mensaje.</div>
                            </div>
                            <div class="col-12">
                                <label for="comentario" class="form-label">Comentario</label>
                                <textarea class="form-control" id="comentario" name="comentario" rows="5" maxlength="500" required><?php echo htmlspecialchars($comentario ?? ''); ?></textarea>
                                <div class="d-flex justify-content-between">
                                    <div class="invalid-feedback">Escribe tu comentario.</div>
                                    <small id="contadorComentario" class="text-muted ms-auto">0 / 500</small>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-oro px-5"><i class="bi bi-send"></i> Enviar mensaje</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
