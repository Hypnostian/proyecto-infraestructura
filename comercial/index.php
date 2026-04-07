<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
require_once 'includes/config.php';
$pageTitle = 'Inicio';
$db = getDB();
$stats = getStats();
include 'includes/header.php';
?>

<!-- HERO -->
<section class="hero">
    <div class="hero__bg"></div>
    <div class="container">
        <div class="hero__grid">
            <div class="hero__content">
                <div class="hero__eyebrow">
                    <span class="hero__eyebrow-line"></span>
                    <span class="label">Empresa Líder en Comercio</span>
                </div>
                <h1 class="display-xl hero__title">
                    Impulsamos<br>
                    <em class="text-gold">tu negocio</em><br>
                    al siguiente nivel
                </h1>
                <p class="hero__sub">
                    Soluciones comerciales completas para empresas que buscan excelencia. 
                    Conectamos proveedores, clientes y productos en un ecosistema eficiente.
                </p>
                <div class="hero__actions">
                    <a href="productos.php" class="btn btn-gold btn-lg">
                        <span>Ver Catálogo</span>
                        <span>→</span>
                    </a>
                    <a href="inscribete.php" class="btn btn-outline btn-lg">Únete Ahora</a>
                </div>
            </div>
            <div class="hero__visual">
                <div class="hero__card-stack">
                    <div class="float-card float-card--main">
                        <div class="float-card__label label">Ventas del Mes</div>
                        <div class="float-card__num">$<?= number_format($stats['pedidos'] * 1247.5, 0, '.', ',') ?></div>
                        <div class="float-card__chart">
                            <?php $heights=[30,50,40,70,55,80,65,90]; foreach($heights as $h): ?>
                            <div class="bar" style="height:<?= $h ?>%"></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="float-card float-card--sec">
                        <div class="float-card__label label">Clientes Activos</div>
                        <div class="float-card__num"><?= number_format($stats['clientes']) ?></div>
                        <div style="margin-top:12px;">
                            <div class="progress"><div class="progress-bar" data-width="78" style="width:0"></div></div>
                            <div style="font-size:.73rem;color:var(--slate-400);margin-top:6px;">78% meta mensual</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FEATURE STRIP -->
        <div class="feature-strip reveal">
            <div class="feature-item">
                <div class="feature-item__icon">📦</div>
                <div class="feature-item__title"><?= number_format($stats['productos']) ?>+ Productos</div>
                <div class="feature-item__sub">Catálogo actualizado</div>
            </div>
            <div class="feature-item">
                <div class="feature-item__icon">🤝</div>
                <div class="feature-item__title"><?= number_format($stats['proveedores']) ?> Proveedores</div>
                <div class="feature-item__sub">Aliados verificados</div>
            </div>
            <div class="feature-item">
                <div class="feature-item__icon">👥</div>
                <div class="feature-item__title"><?= number_format($stats['clientes']) ?> Clientes</div>
                <div class="feature-item__sub">Red en crecimiento</div>
            </div>
            <div class="feature-item">
                <div class="feature-item__icon">📋</div>
                <div class="feature-item__title"><?= number_format($stats['pedidos']) ?> Pedidos</div>
                <div class="feature-item__sub">Procesados con éxito</div>
            </div>
        </div>
    </div>
</section>

<!-- SERVICIOS -->
<section class="section section--dark">
    <div class="container">
        <div class="reveal" style="text-align:center;margin-bottom:60px;">
            <p class="label">Lo Que Hacemos</p>
            <h2 class="display-lg" style="margin-top:8px;">Nuestros Servicios</h2>
            <p style="color:var(--slate-400);max-width:540px;margin:16px auto 0;">
                Ofrecemos una suite completa de soluciones para gestionar tu negocio de principio a fin.
            </p>
        </div>
        <div class="grid-3">
            <?php
            $servicios = [
                ['icon'=>'🏪','title'=>'Gestión de Productos','desc'=>'Administra tu catálogo completo con control de stock, categorías y precios en tiempo real.','link'=>'productos.php'],
                ['icon'=>'🔗','title'=>'Red de Proveedores','desc'=>'Conectamos con los mejores proveedores del mercado para garantizar calidad y precio competitivo.','link'=>'proveedores.php'],
                ['icon'=>'📊','title'=>'Análisis de Clientes','desc'=>'Panel completo con historial de pedidos, preferencias y métricas de valor de cada cliente.','link'=>'clientes.php'],
                ['icon'=>'📅','title'=>'Eventos & Capacitación','desc'=>'Ferias, talleres y conferencias para expandir tu red y conocimientos del sector.','link'=>'eventos.php'],
                ['icon'=>'📝','title'=>'Inscripciones Online','desc'=>'Proceso de registro simplificado para clientes, proveedores y eventos en un solo lugar.','link'=>'inscribete.php'],
                ['icon'=>'⚙️','title'=>'Panel Administrativo','desc'=>'Control total de tu operación con reportes detallados y acceso a todos los módulos.','link'=>'admin/index.php'],
            ];
            foreach ($servicios as $i => $s):
            ?>
            <div class="card reveal reveal-delay-<?= ($i % 3) + 1 ?>">
                <div class="card__body">
                    <div style="font-size:2.5rem;margin-bottom:16px;"><?= $s['icon'] ?></div>
                    <h3 style="font-family:var(--font-display);font-size:1.2rem;font-weight:700;color:var(--cream);margin-bottom:10px;"><?= h($s['title']) ?></h3>
                    <p style="font-size:.87rem;color:var(--slate-400);line-height:1.65;margin-bottom:20px;"><?= h($s['desc']) ?></p>
                    <a href="<?= h($s['link']) ?>" class="btn btn-ghost btn-sm">Explorar →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section class="section--sm" style="background:linear-gradient(135deg,var(--navy-700),var(--navy-800));border-top:1px solid rgba(201,168,76,.15);border-bottom:1px solid rgba(201,168,76,.15);">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:24px;">
        <div>
            <h2 class="display-md text-cream">¿Listo para crecer con nosotros?</h2>
            <p style="color:var(--slate-400);margin-top:8px;">Únete a más de <?= number_format($stats['clientes']) ?> empresas que ya confían en ComercialPro.</p>
        </div>
        <div style="display:flex;gap:16px;flex-wrap:wrap;">
            <a href="inscribete.php" class="btn btn-gold btn-lg">Comenzar Ahora</a>
            <a href="nosotros.php"   class="btn btn-outline">Conocer Más</a>
        </div>
    </div>
</section>

<!-- ÚLTIMOS PRODUCTOS -->
<section class="section section--darker">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:48px;" class="reveal">
            <div>
                <p class="label">Catálogo</p>
                <h2 class="display-md" style="margin-top:6px;">Productos Destacados</h2>
            </div>
            <a href="productos.php" class="btn btn-outline">Ver Todo</a>
        </div>
        <div class="grid-auto">
            <?php foreach (array_slice(getDemoProductos(), 0, 6) as $i => $p): ?>
            <div class="card product-card reveal reveal-delay-<?= ($i % 3) + 1 ?>">
                <div class="card__img-placeholder"><?= ['💻','🖥️','⌨️','🪑','📺','🎧'][$i] ?? '📦' ?></div>
                <div class="card__body">
                    <div class="product-card__cat"><?= h($p['categoria_nombre']) ?></div>
                    <div class="product-card__name"><?= h($p['nombre']) ?></div>
                    <div class="product-card__desc"><?= h(substr($p['descripcion'],0,70)) ?>…</div>
                    <div class="product-card__foot">
                        <span class="product-card__price"><?= formatMoney($p['precio']) ?></span>
                        <?php if ($p['stock'] > 0): ?>
                            <span class="badge badge-green">En stock</span>
                        <?php else: ?>
                            <span class="badge badge-red">Agotado</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
