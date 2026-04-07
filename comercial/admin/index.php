<?php
require_once '../includes/config.php';
$pageTitle = 'Panel Admin';
$stats     = getStats();
$clientes  = getClientesRegistrados();
$productos = getProductosPorCategoria();
$proveedores = getProveedoresActivos();
$db        = getDB();
$isAdmin   = true;
include '../includes/header.php';
?>

<?php if (!$db): ?>
<div class="db-banner" style="margin-top:var(--nav-h);">⚠ Modo demo activo — conecta MariaDB para datos reales en tiempo real</div>
<?php endif; ?>

<div class="admin-layout">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="admin-sidebar__section">
            <div class="admin-sidebar__label">Principal</div>
            <button class="sidebar-link active" onclick="showSection('dashboard')">
                <span class="sidebar-link__icon">📊</span> Dashboard
            </button>
            <button class="sidebar-link" onclick="showSection('productos')">
                <span class="sidebar-link__icon">📦</span> Productos
            </button>
            <button class="sidebar-link" onclick="showSection('clientes')">
                <span class="sidebar-link__icon">👥</span> Clientes
            </button>
            <button class="sidebar-link" onclick="showSection('proveedores')">
                <span class="sidebar-link__icon">🏢</span> Proveedores
            </button>
        </div>
        <div class="admin-sidebar__section">
            <div class="admin-sidebar__label">Gestión</div>
            <button class="sidebar-link" onclick="showSection('pedidos')">
                <span class="sidebar-link__icon">📋</span> Pedidos
            </button>
            <button class="sidebar-link" onclick="showSection('eventos')">
                <span class="sidebar-link__icon">📅</span> Eventos
            </button>
            <button class="sidebar-link" onclick="showSection('stock')">
                <span class="sidebar-link__icon">⚠️</span> Stock Bajo
            </button>
        </div>
        <div class="admin-sidebar__section">
            <div class="admin-sidebar__label">Sistema</div>
            <a class="sidebar-link" href="../index.php">
                <span class="sidebar-link__icon">🌐</span> Ver Sitio
            </a>
            <button class="sidebar-link" onclick="showSection('configuracion')">
                <span class="sidebar-link__icon">⚙️</span> Configuración
            </button>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">

        <!-- ═══ DASHBOARD ═══════════════════════════════════ -->
        <div id="sec-dashboard">
            <div class="admin-header">
                <h1>Dashboard General</h1>
                <p>Bienvenido al panel de administración — <?= date('l, d \d\e F \d\e Y') ?></p>
            </div>

            <!-- KPIs -->
            <div class="grid-4" style="margin-bottom:40px;">
                <div class="stat-card">
                    <div class="stat-card__icon">👥</div>
                    <div class="stat-card__num counter" data-target="<?= $stats['clientes'] ?>"><?= $stats['clientes'] ?></div>
                    <div class="stat-card__label">Clientes Totales</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card__icon">📦</div>
                    <div class="stat-card__num counter" data-target="<?= $stats['productos'] ?>"><?= $stats['productos'] ?></div>
                    <div class="stat-card__label">Productos Activos</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card__icon">📋</div>
                    <div class="stat-card__num counter" data-target="<?= $stats['pedidos'] ?>"><?= $stats['pedidos'] ?></div>
                    <div class="stat-card__label">Pedidos Procesados</div>
                </div>
                <div class="stat-card">
                    <div class="stat-card__icon">🏢</div>
                    <div class="stat-card__num counter" data-target="<?= $stats['proveedores'] ?>"><?= $stats['proveedores'] ?></div>
                    <div class="stat-card__label">Proveedores Activos</div>
                </div>
            </div>

            <!-- ÚLTIMOS CLIENTES -->
            <div class="card" style="margin-bottom:32px;">
                <div class="card__head" style="display:flex;align-items:center;justify-content:space-between;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,.05);">
                    <h3 style="font-family:var(--font-display);font-weight:700;color:var(--cream);">Últimos Clientes Registrados</h3>
                    <a href="../clientes.php" class="btn btn-ghost btn-sm">Ver todos →</a>
                </div>
                <div class="card__body" style="padding-top:0;">
                    <div class="table-wrap" style="border:none;border-radius:0;">
                        <table>
                            <thead><tr><th>Cliente</th><th>Email</th><th>Ciudad</th><th>Pedidos</th><th>Total</th></tr></thead>
                            <tbody>
                            <?php foreach (array_slice($clientes,0,5) as $c): ?>
                            <tr>
                                <td><div style="display:flex;align-items:center;gap:10px;">
                                    <div class="avatar" style="width:32px;height:32px;font-size:.75rem;"><?= strtoupper(substr($c['nombre'],0,1).substr($c['apellido'],0,1)) ?></div>
                                    <span style="color:var(--cream);font-weight:500;"><?= h($c['nombre'].' '.$c['apellido']) ?></span>
                                </div></td>
                                <td><?= h($c['email']) ?></td>
                                <td><?= h($c['ciudad'] ?? '—') ?></td>
                                <td><?= (int)$c['total_pedidos'] ?></td>
                                <td style="color:var(--gold-400);font-weight:600;"><?= formatMoney((float)$c['monto_total']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- DISTRIBUCIÓN CATEGORÍAS -->
            <div class="card">
                <div class="card__head" style="padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,.05);">
                    <h3 style="font-family:var(--font-display);font-weight:700;color:var(--cream);">Productos por Categoría</h3>
                </div>
                <div class="card__body" style="padding-top:16px;">
                    <?php
                    $catCount = [];
                    foreach ($productos as $p) {
                        $cat = $p['categoria_nombre'];
                        $catCount[$cat] = ($catCount[$cat] ?? 0) + 1;
                    }
                    $maxC = max($catCount ?: [1]);
                    foreach ($catCount as $cat => $cnt):
                        $pct = round($cnt / $maxC * 100);
                    ?>
                    <div style="margin-bottom:16px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:.87rem;">
                            <span style="color:var(--cream);"><?= h($cat) ?></span>
                            <span style="color:var(--gold-400);font-weight:600;"><?= $cnt ?> productos</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" data-width="<?= $pct ?>" style="width:0"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div><!-- /dashboard -->

        <!-- ═══ PRODUCTOS ADMIN ══════════════════════════════ -->
        <div id="sec-productos" style="display:none;">
            <div class="admin-header">
                <h1>Gestión de Productos</h1>
                <p>Administra el catálogo completo</p>
            </div>
            <div style="display:flex;justify-content:flex-end;margin-bottom:24px;">
                <button class="btn btn-gold" onclick="alert('Formulario de nuevo producto')">+ Nuevo Producto</button>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach ($productos as $p): ?>
                    <tr>
                        <td style="font-weight:500;color:var(--cream);"><?= h($p['nombre']) ?></td>
                        <td><span class="badge badge-slate"><?= h($p['categoria_nombre']) ?></span></td>
                        <td style="color:var(--gold-400);font-weight:600;"><?= formatMoney($p['precio']) ?></td>
                        <td><?php
                            $s = (int)$p['stock'];
                            $cls = $s===0 ? 'badge-red' : ($s < 15 ? 'badge-gold' : 'badge-green');
                            echo "<span class='badge $cls'>$s</span>";
                        ?></td>
                        <td><span class="badge <?= $p['stock']>0 ? 'badge-green':'badge-red' ?>"><?= $p['stock']>0 ? 'Activo':'Agotado' ?></span></td>
                        <td>
                            <button class="btn btn-ghost btn-sm" onclick="alert('Editar: <?= h(addslashes($p['nombre'])) ?>')">✎ Editar</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ═══ CLIENTES ADMIN ═══════════════════════════════ -->
        <div id="sec-clientes" style="display:none;">
            <div class="admin-header"><h1>Gestión de Clientes</h1><p>Directorio y métricas</p></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Cliente</th><th>Email</th><th>Ciudad</th><th>Pedidos</th><th>Facturación</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach ($clientes as $c): ?>
                    <tr>
                        <td><div style="display:flex;align-items:center;gap:10px;">
                            <div class="avatar" style="width:32px;height:32px;font-size:.75rem;"><?= strtoupper(substr($c['nombre'],0,1).substr($c['apellido'],0,1)) ?></div>
                            <span style="color:var(--cream);font-weight:500;"><?= h($c['nombre'].' '.$c['apellido']) ?></span>
                        </div></td>
                        <td><?= h($c['email']) ?></td>
                        <td><?= h($c['ciudad'] ?? '—') ?></td>
                        <td><?= (int)$c['total_pedidos'] ?></td>
                        <td style="color:var(--gold-400);font-weight:600;"><?= formatMoney((float)$c['monto_total']) ?></td>
                        <td><button class="btn btn-ghost btn-sm" onclick="alert('Ver detalle cliente')">👁 Ver</button></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ═══ PROVEEDORES ADMIN ════════════════════════════ -->
        <div id="sec-proveedores" style="display:none;">
            <div class="admin-header"><h1>Gestión de Proveedores</h1><p>Red de aliados activos</p></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Empresa</th><th>Contacto</th><th>Ciudad</th><th>Productos</th><th>Estado</th><th>Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach ($proveedores as $pv): ?>
                    <tr>
                        <td style="color:var(--cream);font-weight:600;"><?= h($pv['empresa']) ?></td>
                        <td><?= h($pv['contacto']) ?><br><span style="font-size:.78rem;color:var(--slate-500);"><?= h($pv['email']) ?></span></td>
                        <td><?= h($pv['ciudad']) ?></td>
                        <td><?= (int)$pv['total_productos'] ?></td>
                        <td><span class="badge badge-green">Activo</span></td>
                        <td><button class="btn btn-ghost btn-sm" onclick="alert('Editar proveedor')">✎ Editar</button></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ═══ STOCK BAJO ═══════════════════════════════════ -->
        <div id="sec-stock" style="display:none;">
            <div class="admin-header"><h1>⚠️ Stock Bajo</h1><p>Productos que requieren reabastecimiento</p></div>
            <div class="alert alert-info" style="margin-bottom:24px;">
                <strong>Consulta SQL:</strong> <code style="font-family:var(--font-mono);font-size:.82rem;">SELECT * FROM productos WHERE stock &lt; 15 AND activo = 1 ORDER BY stock ASC</code>
            </div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Producto</th><th>Categoría</th><th>Stock Actual</th><th>Nivel</th><th>Acción</th></tr></thead>
                    <tbody>
                    <?php foreach ($productos as $p): 
                        if ($p['stock'] > 15) continue;
                        $nivel = $p['stock'] === 0 ? ['Agotado','badge-red'] : ($p['stock'] < 10 ? ['Crítico','badge-red'] : ['Bajo','badge-gold']);
                    ?>
                    <tr>
                        <td style="color:var(--cream);font-weight:500;"><?= h($p['nombre']) ?></td>
                        <td><span class="badge badge-slate"><?= h($p['categoria_nombre']) ?></span></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px;">
                                <span style="font-weight:700;font-size:1.1rem;color:var(--red-400);"><?= $p['stock'] ?></span>
                                <div class="progress" style="width:80px;">
                                    <div class="progress-bar" style="width:<?= min(100,$p['stock']*3) ?>%;background:var(--red-400);"></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge <?= $nivel[1] ?>"><?= $nivel[0] ?></span></td>
                        <td><button class="btn btn-gold btn-sm" onclick="alert('Solicitar reabastecimiento: <?= h(addslashes($p['nombre'])) ?>')">🔄 Reabastecer</button></td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ═══ PEDIDOS ══════════════════════════════════════ -->
        <div id="sec-pedidos" style="display:none;">
            <div class="admin-header"><h1>Gestión de Pedidos</h1><p>Historial y estado de órdenes</p></div>
            <div class="alert alert-info" style="margin-bottom:24px;">
                <strong>Consulta SQL:</strong> <code style="font-family:var(--font-mono);font-size:.82rem;">SELECT p.*, c.nombre, c.apellido, SUM(dp.subtotal) AS total FROM pedidos p JOIN clientes c ON p.cliente_id=c.id JOIN detalle_pedidos dp ON dp.pedido_id=p.id GROUP BY p.id</code>
            </div>
            <div style="text-align:center;padding:60px;color:var(--slate-500);">
                <div style="font-size:3rem;margin-bottom:16px;">📋</div>
                <p>Conecta la base de datos para ver los pedidos reales.</p>
                <p style="font-size:.83rem;margin-top:8px;">Configura MariaDB en <code>includes/config.php</code></p>
            </div>
        </div>

        <!-- ═══ EVENTOS ADMIN ════════════════════════════════ -->
        <div id="sec-eventos" style="display:none;">
            <div class="admin-header"><h1>Gestión de Eventos</h1><p>Administra la agenda</p></div>
            <?php foreach (getDemoEventos() as $e): 
                $pct = round($e['inscritos'] / max($e['capacidad'],1) * 100);
            ?>
            <div class="card" style="margin-bottom:20px;">
                <div class="card__body">
                    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:16px;">
                        <div>
                            <h3 style="color:var(--cream);font-family:var(--font-display);font-size:1.1rem;font-weight:700;"><?= h($e['titulo']) ?></h3>
                            <p style="color:var(--slate-400);font-size:.85rem;margin-top:4px;"><?= formatDate($e['fecha_inicio']) ?> · <?= h($e['lugar']) ?></p>
                        </div>
                        <div style="display:flex;gap:12px;align-items:center;">
                            <div style="text-align:center;">
                                <div style="font-family:var(--font-display);font-size:1.6rem;font-weight:700;color:var(--gold-400);"><?= $e['inscritos'] ?></div>
                                <div style="font-size:.73rem;color:var(--slate-500);">inscritos / <?= $e['capacidad'] ?></div>
                            </div>
                            <button class="btn btn-outline btn-sm" onclick="alert('Gestionar inscripciones')">Gestionar</button>
                        </div>
                    </div>
                    <div class="progress" style="margin-top:12px;">
                        <div class="progress-bar" data-width="<?= $pct ?>" style="width:0"></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- ═══ CONFIGURACIÓN ════════════════════════════════ -->
        <div id="sec-configuracion" style="display:none;">
            <div class="admin-header"><h1>Configuración del Sistema</h1></div>
            <div class="card">
                <div class="card__body">
                    <h3 style="font-family:var(--font-display);color:var(--cream);margin-bottom:24px;">Estado de Conexión DB</h3>
                    <div class="alert <?= $db ? 'alert-success':'alert-error' ?>">
                        <?= $db ? '✅ Base de datos conectada correctamente a MariaDB' : '❌ Sin conexión a la base de datos — editando config en includes/config.php' ?>
                    </div>
                    <div style="margin-top:24px;">
                        <p class="label" style="margin-bottom:16px;">Parámetros Actuales</p>
                        <div style="background:rgba(0,0,0,.3);border-radius:var(--radius-md);padding:20px;font-family:var(--font-mono);font-size:.85rem;color:var(--slate-300);line-height:1.8;">
                            DB_HOST: <span style="color:var(--gold-400);"><?= DB_HOST ?></span><br>
                            DB_NAME: <span style="color:var(--gold-400);"><?= DB_NAME ?></span><br>
                            DB_USER: <span style="color:var(--gold-400);"><?= DB_USER ?></span><br>
                            DB_PORT: <span style="color:var(--gold-400);"><?= DB_PORT ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<script>
function showSection(name) {
    document.querySelectorAll('[id^="sec-"]').forEach(s => s.style.display='none');
    document.getElementById('sec-'+name).style.display='block';
    document.querySelectorAll('.sidebar-link').forEach(l => l.classList.remove('active'));
    event.currentTarget.classList.add('active');
    // Re-trigger progress bars
    setTimeout(() => {
        document.querySelectorAll('.progress-bar[data-width]').forEach(b => b.style.width = b.dataset.width+'%');
    }, 100);
}
</script>

<?php include '../includes/footer.php'; ?>
