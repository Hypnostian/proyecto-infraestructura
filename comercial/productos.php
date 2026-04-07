<?php
require_once 'includes/config.php';
$pageTitle = 'Productos';

// ── QUERY 1: Productos por categoría ──────────────────────────
$categoriaFiltro = $_GET['categoria'] ?? null;
$busqueda        = trim($_GET['q'] ?? '');
$todos           = getProductosPorCategoria($categoriaFiltro);

// Filtro de búsqueda en memoria (por si no hay DB)
if ($busqueda) {
    $todos = array_filter($todos, fn($p) =>
        stripos($p['nombre'], $busqueda) !== false ||
        stripos($p['descripcion'], $busqueda) !== false
    );
}

$categorias = array_unique(array_column(getDemoProductos(), 'categoria_nombre'));
sort($categorias);

$db = getDB();
include 'includes/header.php';
?>

<?php if (!$db): ?>
<div class="db-banner">⚠ Modo demo activo — conecta MariaDB en <code>includes/config.php</code> para datos reales</div>
<?php endif; ?>

<!-- PAGE HERO -->
<section class="page-hero">
    <div class="container">
        <p class="label page-hero__label">Catálogo Completo</p>
        <h1 class="display-lg page-hero__title">Nuestros <em class="text-gold">Productos</em></h1>
        <p class="page-hero__sub">Encuentra todo lo que tu empresa necesita. Calidad garantizada y precios competitivos en todas las categorías.</p>
    </div>
</section>

<!-- CONTENIDO -->
<section class="section section--darker">
    <div class="container">

        <!-- QUERY BADGE -->
        <div class="alert alert-info reveal" style="margin-bottom:32px;">
            <strong>📊 Consulta SQL activa:</strong> 
            <code style="font-family:var(--font-mono);font-size:.82rem;">
                SELECT p.*, c.nombre AS categoria_nombre FROM productos p 
                JOIN categorias c ON p.categoria_id = c.id 
                WHERE p.activo = 1<?= $categoriaFiltro ? " AND c.nombre = '$categoriaFiltro'" : '' ?> 
                ORDER BY c.nombre, p.nombre
            </code>
        </div>

        <!-- FILTROS -->
        <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:center;margin-bottom:40px;" class="reveal">
            <form method="GET" style="flex:1;min-width:240px;">
                <?php if ($categoriaFiltro): ?><input type="hidden" name="categoria" value="<?= h($categoriaFiltro) ?>"><?php endif; ?>
                <div class="search-box">
                    <input type="text" name="q" value="<?= h($busqueda) ?>" class="form-control" placeholder="Buscar producto…">
                </div>
            </form>
            <div class="filter-bar" style="margin:0;">
                <a href="productos.php" class="filter-btn<?= !$categoriaFiltro ? ' active':'' ?>">Todos</a>
                <?php foreach ($categorias as $cat): ?>
                <a href="?categoria=<?= urlencode($cat) ?><?= $busqueda ? '&q='.urlencode($busqueda):'' ?>" 
                   class="filter-btn<?= $categoriaFiltro===$cat ? ' active':'' ?>">
                    <?= h($cat) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- RESULTADOS -->
        <div style="color:var(--slate-400);font-size:.85rem;margin-bottom:24px;" class="reveal">
            <?= count($todos) ?> producto<?= count($todos)!==1 ? 's':'' ?> encontrado<?= count($todos)!==1 ? 's':'' ?>
            <?= $categoriaFiltro ? " en <strong style='color:var(--gold-400)'>".h($categoriaFiltro)."</strong>" : '' ?>
        </div>

        <?php if (empty($todos)): ?>
        <div style="text-align:center;padding:80px 20px;color:var(--slate-500);">
            <div style="font-size:3rem;margin-bottom:16px;">🔍</div>
            <p>No se encontraron productos con ese criterio.</p>
            <a href="productos.php" class="btn btn-outline btn-sm" style="margin-top:20px;">Ver todos</a>
        </div>
        <?php else: ?>
        <div class="grid-auto">
            <?php 
            $iconos = ['Tecnología'=>'💻','Mobiliario'=>'🪑','Audio'=>'🎧','Papelería'=>'📄'];
            foreach ($todos as $i => $p): 
                $icon = $iconos[$p['categoria_nombre']] ?? '📦';
                $pct  = $p['stock'] > 0 ? min(100, round($p['stock'] / 50 * 100)) : 0;
            ?>
            <div class="card product-card reveal reveal-delay-<?= ($i % 3) + 1 ?>">
                <div class="card__img-placeholder"><?= $icon ?></div>
                <div class="card__body">
                    <div class="product-card__cat"><?= h($p['categoria_nombre']) ?></div>
                    <div class="product-card__name"><?= h($p['nombre']) ?></div>
                    <div class="product-card__desc"><?= h($p['descripcion']) ?></div>
                    <div style="margin:12px 0;">
                        <div class="progress">
                            <div class="progress-bar" data-width="<?= $pct ?>" style="width:0;background:<?= $p['stock']===0 ? 'var(--red-400)' : ($pct < 30 ? 'var(--gold-500)' : 'var(--green-400)') ?>"></div>
                        </div>
                        <div style="font-size:.73rem;color:var(--slate-500);margin-top:4px;">
                            Stock: <?= $p['stock'] ?> unidades
                        </div>
                    </div>
                    <div class="product-card__foot">
                        <span class="product-card__price"><?= formatMoney($p['precio']) ?></span>
                        <?php if ($p['stock'] > 20): ?>
                            <span class="badge badge-green">Disponible</span>
                        <?php elseif ($p['stock'] > 0): ?>
                            <span class="badge badge-gold">Pocas unidades</span>
                        <?php else: ?>
                            <span class="badge badge-red">Agotado</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card__foot">
                    <button class="btn btn-gold btn-sm" style="width:100%;" onclick="alert('Producto agregado al carrito: <?= h(addslashes($p['nombre'])) ?>')">
                        Agregar al Carrito
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
