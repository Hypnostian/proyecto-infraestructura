<?php // includes/footer.php ?>

<!-- FOOTER -->
<footer class="footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <span class="brand-icon">⬡</span>
            <span class="brand-name"><?= SITE_NAME ?></span>
            <p><?= SITE_TAGLINE ?></p>
            <p class="footer__copy">© <?= date('Y') ?> <?= SITE_NAME ?>. Todos los derechos reservados.</p>
        </div>
        <div class="footer__col">
            <h4>Navegación</h4>
            <a href="<?= $basePath ?>index.php">Inicio</a>
            <a href="<?= $basePath ?>nosotros.php">Nosotros</a>
            <a href="<?= $basePath ?>productos.php">Productos</a>
            <a href="<?= $basePath ?>eventos.php">Eventos</a>
        </div>
        <div class="footer__col">
            <h4>Servicios</h4>
            <a href="<?= $basePath ?>proveedores.php">Proveedores</a>
            <a href="<?= $basePath ?>clientes.php">Clientes</a>
            <a href="<?= $basePath ?>inscribete.php">Inscríbete</a>
            <a href="<?= $basePath ?>admin/index.php">Panel Admin</a>
        </div>
        <div class="footer__col">
            <h4>Contacto</h4>
            <p>Calle 72 #10-34, Bogotá</p>
            <p>+57 601 234 5678</p>
            <p>info@comercialpro.co</p>
            <div class="footer__social">
                <a href="#" aria-label="LinkedIn">in</a>
                <a href="#" aria-label="Twitter">𝕏</a>
                <a href="#" aria-label="Instagram">◈</a>
            </div>
        </div>
    </div>
</footer>

<script src="<?= $basePath ?>assets/js/main.js"></script>
<?php if (isset($extraJS)) echo $extraJS; ?>
</body>
</html>
