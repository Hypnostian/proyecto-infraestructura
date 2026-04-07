<?php
// includes/header.php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$isAdmin = strpos($_SERVER['PHP_SELF'], '/admin/') !== false;
$basePath = $isAdmin ? '../' : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle ?? SITE_NAME) ?> — <?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@300;400;500;600&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/main.css">
    <?php if (isset($extraCSS)) echo $extraCSS; ?>
</head>
<body class="page-<?= h($currentPage) ?><?= $isAdmin ? ' is-admin' : '' ?>">

<!-- NAVBAR -->
<header class="navbar" id="navbar">
    <div class="container navbar__inner">
        <a href="<?= $basePath ?>index.php" class="navbar__brand">
            <span class="brand-icon">⬡</span>
            <span class="brand-name"><?= SITE_NAME ?></span>
        </a>

        <nav class="navbar__nav" id="mainNav">
            <a href="<?= $basePath ?>index.php"        class="nav-link<?= $currentPage==='index'       ? ' active':'' ?>">Inicio</a>
            <a href="<?= $basePath ?>nosotros.php"     class="nav-link<?= $currentPage==='nosotros'    ? ' active':'' ?>">Nosotros</a>
            <a href="<?= $basePath ?>productos.php"    class="nav-link<?= $currentPage==='productos'   ? ' active':'' ?>">Productos</a>
            <a href="<?= $basePath ?>proveedores.php"  class="nav-link<?= $currentPage==='proveedores' ? ' active':'' ?>">Proveedores</a>
            <a href="<?= $basePath ?>clientes.php"     class="nav-link<?= $currentPage==='clientes'    ? ' active':'' ?>">Clientes</a>
            <a href="<?= $basePath ?>eventos.php"      class="nav-link<?= $currentPage==='eventos'     ? ' active':'' ?>">Eventos</a>
            <a href="<?= $basePath ?>inscribete.php"   class="nav-link<?= $currentPage==='inscribete'  ? ' active':'' ?>">Inscríbete</a>
            <a href="<?= $basePath ?>admin/index.php"  class="nav-link nav-admin<?= $isAdmin           ? ' active':'' ?>">Admin</a>
        </nav>

        <button class="navbar__toggle" id="navToggle" aria-label="Menú">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
<div class="nav-overlay" id="navOverlay"></div>
