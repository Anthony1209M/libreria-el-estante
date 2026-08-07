<?php
require_once 'config/conexion.php';
$tituloPagina = 'Autores';

$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

$sql = "SELECT a.id_autor, a.nombre, a.apellido, a.ciudad, a.estado, a.pais, a.telefono, b.biografia
        FROM autores a
        LEFT JOIN biografias b ON a.id_autor = b.id_autor
        WHERE 1 = 1";
$parametros = [];

if ($buscar !== '') {
    $sql .= ' AND (a.nombre LIKE :buscar OR a.apellido LIKE :buscar2)';
    $parametros[':buscar']  = '%' . $buscar . '%';
    $parametros[':buscar2'] = '%' . $buscar . '%';
}

$sql .= ' ORDER BY a.apellido ASC, a.nombre ASC';

$consulta = $pdo->prepare($sql);
$consulta->execute($parametros);
$autores = $consulta->fetchAll();

$totalAutores = count($autores);

require_once 'includes/header.php';
?>

<section class="seccion">
    <div class="container">
        <h1 class="titulo-seccion">Nuestros autores</h1>
        <p class="subtitulo-seccion">Conoce a las personas detrás de cada título de nuestro catálogo.</p>

        <form method="GET" action="autores.php" class="barra-filtros row g-3 align-items-end">
            <div class="col-md-8">
                <label for="buscar" class="form-label">Buscar por nombre o apellido</label>
                <input type="text" id="buscar" name="buscar" class="form-control"
                       placeholder="Ej. Ringer, White, Bennet..."
                       value="<?php echo htmlspecialchars($buscar); ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-oro w-100"><i class="bi bi-search"></i> Buscar</button>
                <a href="autores.php" class="btn btn-outline-secondary" title="Limpiar búsqueda"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>

        <span class="badge-total d-inline-block mb-3"><?php echo $totalAutores; ?> autor(es) encontrado(s)</span>

        <?php if ($totalAutores === 0): ?>
            <div class="alert alert-warning">No se encontraron autores con ese criterio.</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($autores as $autor): ?>
                    <?php
                        $iniciales = strtoupper(substr(trim($autor['nombre']), 0, 1) . substr(trim($autor['apellido']), 0, 1));
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="tarjeta-autor d-flex gap-3">
                            <div class="avatar-autor"><?php echo htmlspecialchars($iniciales); ?></div>
                            <div>
                                <h3 class="h5 mb-1"><?php echo htmlspecialchars(trim($autor['nombre']) . ' ' . trim($autor['apellido'])); ?></h3>
                                <p class="id-autor mb-1">ID: <?php echo htmlspecialchars($autor['id_autor']); ?></p>
                                <p class="small mb-2"><i class="bi bi-geo-alt"></i>
                                    <?php echo htmlspecialchars($autor['ciudad'] . ', ' . $autor['estado'] . ', ' . $autor['pais']); ?>
                                </p>
                                <?php if (!empty($autor['biografia'])): ?>
                                    <p class="small text-muted mb-0"><?php echo htmlspecialchars(substr($autor['biografia'], 0, 110)) . '…'; ?></p>
                                <?php else: ?>
                                    <p class="small text-muted mb-0 fst-italic">Biografía no disponible.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
