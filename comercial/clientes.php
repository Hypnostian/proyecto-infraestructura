<?php
require_once 'includes/config.php';
$pageTitle = 'Clientes';

// ── QUERY 2: Clientes registrados con conteo de pedidos ───────
$clientes = getClientesRegistrados();
$db = getDB();
include 'includes/header.php';
?>

<?php if (!$db): ?>
<div class="db-banner">⚠ Modo demo activo — conecta MariaDB en <code>includes/config.php</code> para datos reales</div>
<?php endif; ?>

<section class="page-hero">
    <div class="container">
        <p class="label page-hero__label">Gestión</p>
        <h1 class="display-lg page-hero__title">Clientes <em class="text-gold">Registrados</em></h1>
        <p class="page-hero__sub">Directorio completo de clientes con historial de pedidos y métricas de valor.</p>
    </div>
</section>

<section class="section section--darker">
    <div class="container">

        <!-- QUERY BADGE -->
        <div class="alert alert-info reveal" style="margin-bottom:32px;">
            <strong>📊 Consulta SQL activa:</strong>
            <code style="font-family:var(--font-mono);font-size:.82rem;">
                SELECT c.*, COUNT(p.id) AS total_pedidos, SUM(p.total) AS monto_total 
                FROM clientes c LEFT JOIN pedidos p ON p.cliente_id = c.id 
                GROUP BY c.id ORDER BY c.apellido, c.nombre
            </code>
        </div>

        <!-- STATS ROW -->
        <div class="grid-4 reveal" style="margin-bottom:48px;">
            <div class="stat-card">
                <div class="stat-card__icon">👥</div>
                <div class="stat-card__num counter" data-target="<?= count($clientes) ?>"><?= count($clientes) ?></div>
                <div class="stat-card__label">Total Clientes</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon">📋</div>
                <div class="stat-card__num counter" data-target="<?= array_sum(array_column($clientes,'total_pedidos')) ?>">0</div>
                <div class="stat-card__label">Pedidos Totales</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon">💰</div>
                <div class="stat-card__num" style="font-size:1.8rem;">
                    $<?= number_format(array_sum(array_column($clientes,'monto_total')), 0, '.', ',') ?>
                </div>
                <div class="stat-card__label">Facturación Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__icon">⭐</div>
                <div class="stat-card__num" style="font-size:1.8rem;">
                    $<?= count($clientes) > 0 ? number_format(array_sum(array_column($clientes,'monto_total')) / count($clientes), 0, '.', ',') : '0' ?>
                </div>
                <div class="stat-card__label">Ticket Promedio</div>
            </div>
        </div>

        <!-- BUSCADOR -->
        <div style="display:flex;gap:16px;align-items:center;margin-bottom:32px;" class="reveal">
            <div class="search-box" style="flex:1;max-width:400px;">
                <input type="text" class="form-control js-search" data-target=".cliente-row" placeholder="Buscar cliente…">
            </div>
            <span style="color:var(--slate-500);font-size:.85rem;"><?= count($clientes) ?> clientes</span>
        </div>

        <!-- TABLA -->
        <div class="table-wrap reveal">
            <table>
                <thead>
                    <tr>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th>Ciudad</th>
                        <th>Pedidos</th>
                        <th>Facturación</th>
                        <th>Registro</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($clientes as $c): ?>
                <tr class="cliente-row searchable-row">
                    <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div class="avatar"><?= strtoupper(substr($c['nombre'],0,1).substr($c['apellido'],0,1)) ?></div>
                            <div>
                                <div style="font-weight:600;color:var(--cream);"><?= h($c['nombre'].' '.$c['apellido']) ?></div>
                                <div style="font-size:.78rem;color:var(--slate-500);">ID #<?= h($c['id']) ?></div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="font-size:.87rem;"><?= h($c['email']) ?></div>
                        <div style="font-size:.8rem;color:var(--slate-500);"><?= h($c['telefono']) ?></div>
                    </td>
                    <td><?= h($c['ciudad'] ?? '—') ?></td>
                    <td>
                        <span style="font-weight:600;color:var(--cream);"><?= (int)$c['total_pedidos'] ?></span>
                        <span style="color:var(--slate-500);font-size:.8rem;"> pedidos</span>
                    </td>
                    <td style="font-weight:600;color:var(--gold-400);"><?= formatMoney((float)$c['monto_total']) ?></td>
                    <td style="font-size:.83rem;"><?= isset($c['fecha_registro']) ? formatDate($c['fecha_registro']) : '—' ?></td>
                    <td>
                        <?php $activo = ($c['total_pedidos'] ?? 0) > 0; ?>
                        <span class="badge <?= $activo ? 'badge-green':'badge-slate' ?>">
                            <?= $activo ? 'Activo':'Nuevo' ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
