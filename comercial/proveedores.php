<?php
require_once 'includes/config.php';
$pageTitle = 'Proveedores';

// ── QUERY 3: Proveedores activos con conteo de productos ──────
$proveedores = getProveedoresActivos();
$db = getDB();
include 'includes/header.php';
?>

<?php if (!$db): ?>
<div class="db-banner">⚠ Modo demo activo — conecta MariaDB en <code>includes/config.php</code> para datos reales</div>
<?php endif; ?>

<section class="page-hero">
    <div class="container">
        <p class="label page-hero__label">Red de Alianzas</p>
        <h1 class="display-lg page-hero__title">Proveedores <em class="text-gold">Activos</em></h1>
        <p class="page-hero__sub">Trabajamos con los mejores proveedores del país para garantizarte calidad y disponibilidad en todo momento.</p>
    </div>
</section>

<section class="section section--darker">
    <div class="container">

        <!-- QUERY BADGE -->
        <div class="alert alert-info reveal" style="margin-bottom:32px;">
            <strong>📊 Consulta SQL activa:</strong>
            <code style="font-family:var(--font-mono);font-size:.82rem;">
                SELECT pv.*, COUNT(DISTINCT pr.id) AS total_productos 
                FROM proveedores pv LEFT JOIN productos pr ON pr.proveedor_id = pv.id 
                WHERE pv.activo = 1 GROUP BY pv.id ORDER BY pv.empresa
            </code>
        </div>

        <!-- STATS -->
        <div class="grid-3 reveal" style="margin-bottom:56px;">
            <div class="stat-card">
                <div class="stat-card__icon">🏢</div>
                <div class="stat-card__num counter" data-target="<?= count($proveedores) ?>"><?= count($proveedores) ?></div>
                <div class="stat-card__label">Proveedores Activos</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon">📦</div>
                <div class="stat-card__num counter" data-target="<?= array_sum(array_column($proveedores,'total_productos')) ?>">0</div>
                <div class="stat-card__label">Productos Disponibles</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon">🌎</div>
                <div class="stat-card__num counter" data-target="<?= count(array_unique(array_column($proveedores,'ciudad'))) ?>">0</div>
                <div class="stat-card__label">Ciudades</div>
            </div>
        </div>

        <!-- BÚSQUEDA -->
        <div style="display:flex;gap:16px;margin-bottom:36px;" class="reveal">
            <div class="search-box" style="max-width:400px;flex:1;">
                <input type="text" class="form-control js-search" data-target=".proveedor-name" placeholder="Buscar proveedor…">
            </div>
        </div>

        <!-- CARDS -->
        <div class="grid-auto">
            <?php 
            $catIcons = ['Tecnología'=>'💻','Mobiliario'=>'🪑','Audio/Video'=>'🎧','Papelería'=>'📄','Electrónica'=>'⚡'];
            foreach ($proveedores as $i => $pv): 
                $icon = $catIcons[$pv['categoria'] ?? ''] ?? '🏢';
                $maxProd = max(array_column($proveedores,'total_productos') ?: [1]);
                $pct = $maxProd > 0 ? round($pv['total_productos'] / $maxProd * 100) : 0;
            ?>
            <div class="card reveal reveal-delay-<?= ($i % 3) + 1 ?>">
                <div class="card__body">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px;">
                        <div style="width:56px;height:56px;background:linear-gradient(135deg,var(--navy-700),var(--navy-600));border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:1.8rem;flex-shrink:0;">
                            <?= $icon ?>
                        </div>
                        <span class="badge badge-green">Activo</span>
                    </div>
                    <h3 class="proveedor-name" style="font-family:var(--font-display);font-size:1.1rem;font-weight:700;color:var(--cream);margin-bottom:6px;line-height:1.3;">
                        <?= h($pv['empresa']) ?>
                    </h3>
                    <p style="font-size:.82rem;color:var(--gold-500);margin-bottom:16px;"><?= h($pv['categoria'] ?? 'General') ?></p>
                    
                    <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px;">
                        <div style="display:flex;gap:8px;align-items:center;font-size:.83rem;color:var(--slate-400);">
                            <span style="color:var(--gold-500);">👤</span> <?= h($pv['contacto']) ?>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center;font-size:.83rem;color:var(--slate-400);">
                            <span style="color:var(--gold-500);">📧</span> <?= h($pv['email']) ?>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center;font-size:.83rem;color:var(--slate-400);">
                            <span style="color:var(--gold-500);">📞</span> <?= h($pv['telefono']) ?>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center;font-size:.83rem;color:var(--slate-400);">
                            <span style="color:var(--gold-500);">📍</span> <?= h($pv['ciudad']) ?>
                        </div>
                    </div>

                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:.78rem;color:var(--slate-500);margin-bottom:6px;">
                            <span>Productos activos</span>
                            <span style="color:var(--gold-400);font-weight:600;"><?= (int)$pv['total_productos'] ?></span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" data-width="<?= $pct ?>" style="width:0"></div>
                        </div>
                    </div>
                </div>
                <div class="card__foot">
                    <a href="mailto:<?= h($pv['email']) ?>" class="btn btn-outline btn-sm" style="width:100%;justify-content:center;">
                        Contactar
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CONVERTIRSE EN PROVEEDOR -->
<section class="section section--dark" style="text-align:center;">
    <div class="container">
        <div class="reveal">
            <div style="font-size:3rem;margin-bottom:16px;">🤝</div>
            <h2 class="display-md">¿Quieres ser nuestro proveedor?</h2>
            <p style="color:var(--slate-400);max-width:500px;margin:16px auto 32px;">
                Únete a nuestra red de aliados estratégicos y lleva tus productos a cientos de clientes en todo el país.
            </p>
            <a href="inscribete.php?tipo=proveedor" class="btn btn-gold btn-lg">Aplicar como Proveedor</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
