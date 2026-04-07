<?php
require_once 'includes/config.php';
$pageTitle = 'Nosotros';
include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="label page-hero__label">Quiénes Somos</p>
        <h1 class="display-lg page-hero__title">Más de 15 años <em class="text-gold">liderando</em> el comercio</h1>
        <p class="page-hero__sub">Somos una empresa colombiana comprometida con la excelencia comercial, conectando empresas y creando valor para toda la cadena de suministro.</p>
    </div>
</section>

<!-- MISIÓN / VISIÓN -->
<section class="section section--darker">
    <div class="container">
        <div class="grid-2" style="gap:48px;align-items:center;">
            <div class="reveal">
                <p class="label" style="margin-bottom:12px;">Nuestra Esencia</p>
                <h2 class="display-md" style="margin-bottom:24px;">Misión &amp; Visión</h2>
                <div style="margin-bottom:28px;">
                    <h3 style="font-family:var(--font-display);font-size:1.15rem;color:var(--gold-400);margin-bottom:10px;">🎯 Misión</h3>
                    <p style="color:var(--slate-400);line-height:1.75;">
                        Facilitar conexiones comerciales eficientes entre proveedores, empresas y consumidores, 
                        ofreciendo una plataforma tecnológica de vanguardia con atención personalizada y 
                        soluciones a la medida de cada cliente.
                    </p>
                </div>
                <div>
                    <h3 style="font-family:var(--font-display);font-size:1.15rem;color:var(--gold-400);margin-bottom:10px;">🔭 Visión</h3>
                    <p style="color:var(--slate-400);line-height:1.75;">
                        Ser la plataforma comercial líder de América Latina para el año 2030, reconocida por 
                        nuestra innovación, confiabilidad y el impacto positivo que generamos en el ecosistema 
                        empresarial de la región.
                    </p>
                </div>
            </div>
            <div class="reveal reveal-delay-2">
                <div style="background:var(--navy-800);border:1px solid rgba(201,168,76,.15);border-radius:var(--radius-xl);padding:40px;position:relative;overflow:hidden;">
                    <div style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;background:radial-gradient(rgba(201,168,76,.15),transparent);border-radius:50%;"></div>
                    <?php
                    $numeros = [
                        ['num'=>'2008','label'=>'Año de fundación'],
                        ['num'=>'15+','label'=>'Años de experiencia'],
                        ['num'=>'8','label'=>'Ciudades presentes'],
                        ['num'=>'50+','label'=>'Empleados'],
                    ];
                    foreach($numeros as $n):
                    ?>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 0;border-bottom:1px solid rgba(255,255,255,.06);">
                        <span style="color:var(--slate-400);font-size:.9rem;"><?= h($n['label']) ?></span>
                        <span style="font-family:var(--font-display);font-size:1.6rem;font-weight:700;color:var(--gold-400);"><?= h($n['num']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- VALORES -->
<section class="section section--dark">
    <div class="container">
        <div style="text-align:center;margin-bottom:56px;" class="reveal">
            <p class="label">Lo Que Nos Define</p>
            <h2 class="display-md" style="margin-top:10px;">Nuestros Valores</h2>
        </div>
        <div class="values-grid">
            <?php
            $valores = [
                ['icon'=>'🏆','title'=>'Excelencia','text'=>'Buscamos la perfección en cada proceso, producto y servicio que ofrecemos a nuestros clientes y aliados.'],
                ['icon'=>'🤝','title'=>'Integridad','text'=>'Actuamos con transparencia y honestidad en todas nuestras relaciones comerciales y decisiones empresariales.'],
                ['icon'=>'💡','title'=>'Innovación','text'=>'Adoptamos tecnologías y metodologías de vanguardia para mantenernos a la delantera del mercado.'],
                ['icon'=>'🌱','title'=>'Sostenibilidad','text'=>'Comprometidos con prácticas responsables que generen valor social y ambiental a largo plazo.'],
                ['icon'=>'👥','title'=>'Trabajo en Equipo','text'=>'Creemos en el poder de la colaboración. Juntos alcanzamos metas que individualmente serían imposibles.'],
                ['icon'=>'📈','title'=>'Orientación al Resultado','text'=>'Enfocamos nuestros esfuerzos en generar resultados concretos y medibles para nuestros clientes.'],
            ];
            foreach ($valores as $i => $v):
            ?>
            <div class="value-item reveal reveal-delay-<?= ($i%3)+1 ?>">
                <div class="value-item__icon"><?= $v['icon'] ?></div>
                <div class="value-item__title"><?= h($v['title']) ?></div>
                <div class="value-item__text"><?= h($v['text']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- HISTORIA -->
<section class="section section--darker">
    <div class="container">
        <div class="grid-2" style="gap:64px;align-items:start;">
            <div class="reveal">
                <p class="label" style="margin-bottom:12px;">Historia</p>
                <h2 class="display-md" style="margin-bottom:36px;">Nuestra trayectoria</h2>
                <div class="timeline">
                    <?php
                    $hitos = [
                        ['year'=>'08','title'=>'Fundación','desc'=>'Abrimos nuestras puertas en Bogotá con 5 empleados y un catálogo de 50 productos.'],
                        ['year'=>'12','title'=>'Expansión Nacional','desc'=>'Alcanzamos presencia en 4 ciudades y superamos los 1.000 clientes activos.'],
                        ['year'=>'16','title'=>'Transformación Digital','desc'=>'Lanzamos nuestra primera plataforma digital, multiplicando las ventas por 3x.'],
                        ['year'=>'20','title'=>'Red de Proveedores','desc'=>'Consolidamos alianzas con más de 50 proveedores nacionales e internacionales.'],
                        ['year'=>'24','title'=>'Nuevo Sistema','desc'=>'Implementamos ComercialPro, nuestra solución integral de gestión empresarial.'],
                    ];
                    foreach ($hitos as $h):
                    ?>
                    <div class="timeline-item" data-year="20<?= $h['year'] ?>">
                        <strong style="color:var(--cream);font-size:.95rem;"><?= h($h['title']) ?></strong>
                        <p style="color:var(--slate-400);font-size:.85rem;margin-top:4px;line-height:1.6;"><?= h($h['desc']) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="reveal reveal-delay-2">
                <p class="label" style="margin-bottom:24px;">Equipo Directivo</p>
                <div class="team-grid" style="grid-template-columns:repeat(2,1fr);">
                    <?php
                    $equipo = [
                        ['emoji'=>'👨‍💼','name'=>'Roberto Herrera','role'=>'CEO & Fundador'],
                        ['emoji'=>'👩‍💼','name'=>'María Castellanos','role'=>'Directora Comercial'],
                        ['emoji'=>'👨‍💻','name'=>'Diego Ramírez','role'=>'CTO'],
                        ['emoji'=>'👩‍🔬','name'=>'Ana Morales','role'=>'Directora de Operaciones'],
                    ];
                    foreach ($equipo as $m):
                    ?>
                    <div class="team-card card" style="padding:24px 16px;">
                        <div class="team-card__avatar"><?= $m['emoji'] ?></div>
                        <div class="team-card__name"><?= h($m['name']) ?></div>
                        <div class="team-card__role"><?= h($m['role']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
