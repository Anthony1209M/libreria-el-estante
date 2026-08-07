<?php
require_once 'config/conexion.php';
$tituloPagina = 'Libros';

// ---- Filtros recibidos por GET ----
$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';
$tipo   = isset($_GET['tipo']) ? trim($_GET['tipo']) : '';

// ---- Lista de tipos/categorías disponibles (para el <select>) ----
$tipos = $pdo->query('SELECT DISTINCT tipo FROM titulos ORDER BY tipo')->fetchAll(PDO::FETCH_COLUMN);

// ---- Construcción de la consulta con PDO (sentencias preparadas) ----
$sql = "SELECT t.id_titulo, t.titulo, t.tipo, t.precio, t.total_ventas, t.fecha_pub, p.nombre_pub
        FROM titulos t
        LEFT JOIN publicadores p ON t.id_pub = p.id_pub
        WHERE 1 = 1";
$parametros = [];

if ($buscar !== '') {
    $sql .= ' AND t.titulo LIKE :buscar';
    $parametros[':buscar'] = '%' . $buscar . '%';
}
if ($tipo !== '') {
    $sql .= ' AND t.tipo = :tipo';
    $parametros[':tipo'] = $tipo;
}

$sql .= ' ORDER BY t.titulo ASC';

$consulta = $pdo->prepare($sql);
$consulta->execute($parametros);
$libros = $consulta->fetchAll();

// ---- Total de resultados con count() ----
$totalResultados = count($libros);

require_once 'includes/header.php';
?>

<section class="seccion">
    <div class="container">
        <h1 class="titulo-seccion">Catálogo de libros</h1>
        <p class="subtitulo-seccion">Explora todos los títulos disponibles en nuestra librería.</p>

        <!-- Filtros por GET -->
        <form method="GET" action="libros.php" class="barra-filtros row g-3 align-items-end">
            <div class="col-md-5">
                <label for="buscar" class="form-label">Buscar por título</label>
                <input type="text" id="buscar" name="buscar" class="form-control"
                       placeholder="Ej. Computadoras, cocina, negocios..."
                       value="<?php echo htmlspecialchars($buscar); ?>">
            </div>
            <div class="col-md-4">
                <label for="tipo" class="form-label">Categoría</label>
                <select id="tipo" name="tipo" class="form-select">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($tipos as $t): ?>
                        <option value="<?php echo htmlspecialchars($t); ?>" <?php echo ($tipo === $t) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($t); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-oro w-100"><i class="bi bi-search"></i> Filtrar</button>
                <a href="libros.php" class="btn btn-outline-secondary" title="Limpiar filtros"><i class="bi bi-x-lg"></i></a>
            </div>
        </form>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="badge-total"><?php echo $totalResultados; ?> libro(s) encontrado(s)</span>
            <input type="text" id="buscadorLibros" class="form-control form-control-sm w-auto d-none d-md-block"
                   placeholder="Filtrar en esta página...">
        </div>

        <?php if ($totalResultados === 0): ?>
            <div class="alert alert-warning">No se encontraron libros con los criterios indicados.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle bg-white rounded-3 overflow-hidden">
                    <thead class="table-dark">
                        <tr>
                            <th>Título</th>
                            <th>Categoría</th>
                            <th>Editorial</th>
                            <th>Precio</th>
                            <th>Ventas</th>
                            <th>Publicación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($libros as $libro): ?>
                            <tr class="fila-libro">
                                <td><strong><?php echo htmlspecialchars($libro['titulo']); ?></strong>
                                    <div class="small text-muted">Código: <?php echo htmlspecialchars($libro['id_titulo']); ?></div>
                                </td>
                                <td><span class="tipo"><?php echo htmlspecialchars($libro['tipo']); ?></span></td>
                                <td><?php echo htmlspecialchars($libro['nombre_pub'] ?? '—'); ?></td>
                                <td><?php echo $libro['precio'] !== null ? '$' . number_format($libro['precio'], 2) : '—'; ?></td>
                                <td><?php echo $libro['total_ventas'] !== null ? (int)$libro['total_ventas'] : '—'; ?></td>
                                <td><?php echo $libro['fecha_pub'] ? date('d/m/Y', strtotime($libro['fecha_pub'])) : '—'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
