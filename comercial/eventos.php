<?php
require_once 'includes/config.php';
$pageTitle = 'Eventos';
$eventos = getEventos();
$db = getDB();
include 'includes/header.php';
?>

<?php if (!$db): ?>
<div class="db-banner">⚠ Modo demo activo — conecta MariaDB en <code>includes/config.php</code> para datos reales</div>
<?php endif; ?>

<section class="page-hero">
    <div class="container">
        <p class="label page-hero__label">Agenda 2025</p>
        <h1 class="display-lg page-hero__title">Eventos & <em class="text-gold">Capacitaciones</em></h1>
        <p class="page-hero__sub">Ferias comerciales, talleres de formación y encuentros de networking para potenciar tu empresa.</p>
    </div>
</section>

<section class="section section--darker">
    <div class="container">

        <!-- TIPOS FILTER -->
        <div class="filter-bar reveal" style="margin-bottom:40px;">
            <button class="filter-btn active" data-group="tipo" data-filter="all">Todos</button>
            <button class="filter-btn" data-group="tipo" data-filter="Feria">Ferias</button>
            <button class="filter-btn" data-group="tipo" data-filter="Taller">Talleres</button>
            <button class="filter-btn" data-group="tipo" data-filter="Conferencia">Conferencias</button>
            <button class="filter-btn" data-group="tipo" data-filter="Networking">Networking</button>
        </div>

        <div class="grid-2">
            <?php foreach ($eventos as $i => $e):
                $inscritos  = (int)($e['inscritos'] ?? 0);
                $capacidad  = (int)($e['capacidad'] ?? 1);
                $pct        = $capacidad > 0 ? min(100, round($inscritos / $capacidad * 100)) : 0;
                $disponibles= $capacidad - $inscritos;
                $tipoBadge  = ['Feria'=>'badge-gold','Taller'=>'badge-green','Conferencia'=>'badge-slate','Networking'=>'badge-green'][$e['tipo']] ?? 'badge-slate';
                $iconoTipo  = ['Feria'=>'🏪','Taller'=>'📚','Conferencia'=>'🎤','Networking'=>'🤝'][$e['tipo']] ?? '📅';
            ?>
            <div class="card filterable reveal reveal-delay-<?= ($i%2)+1 ?>" data-category="<?= h($e['tipo']) ?>">
                <div style="padding:20px 24px;background:linear-gradient(135deg,var(--navy-700),var(--navy-800));border-bottom:1px solid rgba(201,168,76,.1);">
                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                        <span style="font-size:2rem;"><?= $iconoTipo ?></span>
                        <span class="badge <?= $tipoBadge ?>"><?= h($e['tipo']) ?></span>
                        <?php if ($disponibles <= 0): ?>
                            <span class="badge badge-red">Sin cupos</span>
                        <?php elseif ($pct >= 80): ?>
                            <span class="badge badge-gold">Casi lleno</span>
                        <?php endif; ?>
                    </div>
                    <h3 class="evento-card__title"><?= h($e['titulo']) ?></h3>
                </div>
                <div class="card__body">
                    <p style="color:var(--slate-400);font-size:.87rem;line-height:1.65;margin-bottom:20px;"><?= h($e['descripcion']) ?></p>
                    
                    <div class="evento-card__meta">
                        <div class="evento-card__meta-item">
                            <span>📅</span>
                            <span><?= formatDate($e['fecha_inicio']) ?>
                            <?= $e['fecha_inicio'] !== $e['fecha_fin'] ? ' — '.formatDate($e['fecha_fin']) : '' ?>
                            </span>
                        </div>
                        <div class="evento-card__meta-item">
                            <span>📍</span><span><?= h($e['lugar']) ?></span>
                        </div>
                        <div class="evento-card__meta-item">
                            <span>💰</span>
                            <span><?= $e['precio'] > 0 ? formatMoney($e['precio']) : '<strong style="color:var(--green-400)">Gratuito</strong>' ?></span>
                        </div>
                    </div>

                    <div class="evento-progress">
                        <div class="evento-progress__label">
                            <span><?= $inscritos ?> inscritos</span>
                            <span><?= $disponibles > 0 ? $disponibles.' cupos disponibles' : 'Lleno' ?></span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" data-width="<?= $pct ?>" 
                                 style="width:0;background:<?= $pct >= 90 ? 'var(--red-400)' : ($pct >= 70 ? 'var(--gold-500)' : 'var(--green-400)') ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card__foot" style="display:flex;gap:12px;">
                    <?php if ($disponibles > 0): ?>
                    <a href="inscribete.php?evento=<?= $e['id'] ?>" class="btn btn-gold btn-sm" style="flex:1;justify-content:center;">
                        Inscribirme
                    </a>
                    <?php else: ?>
                    <button class="btn btn-ghost btn-sm" style="flex:1;" disabled>Sin cupos</button>
                    <?php endif; ?>
                    <button class="btn btn-outline btn-sm" onclick="alert('Compartiendo: <?= h(addslashes($e['titulo'])) ?>')">
                        ⬡ Compartir
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
