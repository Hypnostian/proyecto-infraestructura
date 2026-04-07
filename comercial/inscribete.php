<?php
require_once 'includes/config.php';
$pageTitle = 'Inscríbete';

$tipo    = $_GET['tipo'] ?? 'cliente';
$evento  = (int)($_GET['evento'] ?? 0);
$eventos = getDemoEventos();

// ── Procesar formulario ────────────────────────────────────────
$mensaje = '';
$error   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $campos = ['nombre','apellido','email','telefono'];
    $valido = true;
    foreach ($campos as $c) { if (empty($_POST[$c])) { $valido = false; break; } }
    
    if ($valido) {
        $db = getDB();
        if ($db) {
            try {
                $tipoPost = h($_POST['tipo_registro'] ?? 'cliente');
                if ($tipoPost === 'evento') {
                    $stmt = $db->prepare("INSERT INTO inscripciones (nombre, apellido, email, telefono, evento_id, fecha_inscripcion) VALUES (?,?,?,?,?,NOW())");
                    $stmt->execute([$_POST['nombre'], $_POST['apellido'], $_POST['email'], $_POST['telefono'], $_POST['evento_id']]);
                } else {
                    $table = $tipoPost === 'proveedor' ? 'proveedores' : 'clientes';
                    $stmt = $db->prepare("INSERT INTO $table (nombre, apellido, email, telefono, fecha_registro) VALUES (?,?,?,?,NOW())");
                    $stmt->execute([$_POST['nombre'], $_POST['apellido'], $_POST['email'], $_POST['telefono']]);
                }
                $mensaje = "¡Registro exitoso! Nos pondremos en contacto contigo pronto.";
            } catch (PDOException $e) {
                $error = "Error al guardar: " . $e->getMessage();
            }
        } else {
            // Modo demo
            $mensaje = "¡Registro recibido! (Modo demo — conecta la BD para persistir datos)";
        }
    } else {
        $error = "Por favor completa todos los campos obligatorios.";
    }
}

include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <p class="label page-hero__label">Únete</p>
        <h1 class="display-lg page-hero__title"><em class="text-gold">Inscríbete</em> Hoy</h1>
        <p class="page-hero__sub">Completa el formulario y forma parte de la red comercial más grande del país.</p>
    </div>
</section>

<section class="section section--darker">
    <div class="container" style="max-width:900px;">

        <!-- TIPO SELECTOR -->
        <div class="filter-bar reveal" style="justify-content:center;margin-bottom:48px;">
            <button class="filter-btn <?= $tipo==='cliente'    ? 'active':'' ?>" onclick="setTipo('cliente')">👤 Cliente</button>
            <button class="filter-btn <?= $tipo==='proveedor'  ? 'active':'' ?>" onclick="setTipo('proveedor')">🏢 Proveedor</button>
            <button class="filter-btn <?= $tipo==='evento'     ? 'active':'' ?>" onclick="setTipo('evento')">📅 Evento</button>
        </div>

        <?php if ($mensaje): ?>
        <div class="alert alert-success reveal"><?= h($mensaje) ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-error reveal"><?= h($error) ?></div>
        <?php endif; ?>

        <form method="POST" class="validate reveal" id="inscForm">
            <input type="hidden" name="tipo_registro" id="tipoInput" value="<?= h($tipo) ?>">
            
            <div class="card">
                <div class="card__body" style="padding:40px;">

                    <div style="margin-bottom:32px;">
                        <h2 class="display-md" style="margin-bottom:8px;" id="formTitle">
                            <?= $tipo==='evento' ? 'Registro para Evento' : ($tipo==='proveedor' ? 'Registro de Proveedor' : 'Registro de Cliente') ?>
                        </h2>
                        <p style="color:var(--slate-400);font-size:.9rem;">Los campos marcados con <span style="color:var(--red-400)">*</span> son obligatorios.</p>
                    </div>

                    <!-- DATOS PERSONALES -->
                    <div class="divider"><span>◆</span></div>
                    <p class="label" style="margin-bottom:20px;">Datos Personales</p>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Nombre <span style="color:var(--red-400)">*</span></label>
                            <input type="text" name="nombre" class="form-control" required placeholder="Tu nombre">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Apellido <span style="color:var(--red-400)">*</span></label>
                            <input type="text" name="apellido" class="form-control" required placeholder="Tu apellido">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Correo Electrónico <span style="color:var(--red-400)">*</span></label>
                            <input type="email" name="email" class="form-control" required placeholder="tu@email.com">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Teléfono <span style="color:var(--red-400)">*</span></label>
                            <input type="tel" name="telefono" class="form-control" required placeholder="+57 300 000 0000">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Ciudad</label>
                        <select name="ciudad" class="form-control">
                            <option value="">Selecciona tu ciudad</option>
                            <?php foreach(['Bogotá','Medellín','Cali','Barranquilla','Bucaramanga','Cartagena','Pereira','Manizales','Otra'] as $c): ?>
                            <option value="<?= h($c) ?>"><?= h($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- SECCIÓN EVENTO -->
                    <div id="secEvento" style="display:<?= $tipo==='evento' ? 'block':'none' ?>">
                        <div class="divider"><span>◆</span></div>
                        <p class="label" style="margin-bottom:20px;">Selección de Evento</p>
                        <div class="form-group">
                            <label class="form-label">Evento <span style="color:var(--red-400)">*</span></label>
                            <select name="evento_id" class="form-control">
                                <option value="">Selecciona un evento</option>
                                <?php foreach ($eventos as $ev): ?>
                                <option value="<?= $ev['id'] ?>" <?= $evento===$ev['id']?'selected':'' ?>>
                                    <?= h($ev['titulo']) ?> — <?= formatDate($ev['fecha_inicio']) ?>
                                    <?= $ev['precio'] > 0 ? ' ('.formatMoney($ev['precio']).')':' (Gratuito)' ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- SECCIÓN PROVEEDOR -->
                    <div id="secProveedor" style="display:<?= $tipo==='proveedor' ? 'block':'none' ?>">
                        <div class="divider"><span>◆</span></div>
                        <p class="label" style="margin-bottom:20px;">Información Empresarial</p>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Empresa / Razón Social</label>
                                <input type="text" name="empresa" class="form-control" placeholder="Nombre de tu empresa">
                            </div>
                            <div class="form-group">
                                <label class="form-label">NIT</label>
                                <input type="text" name="nit" class="form-control" placeholder="900.000.000-0">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Categoría de Productos</label>
                            <select name="categoria" class="form-control">
                                <option value="">Selecciona categoría</option>
                                <?php foreach(['Tecnología','Mobiliario','Audio/Video','Papelería','Electrónica','Alimentos','Ropa','Servicios','Otra'] as $cat): ?>
                                <option><?= h($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- SECCIÓN CLIENTE -->
                    <div id="secCliente" style="display:<?= $tipo==='cliente' ? 'block':'none' ?>">
                        <div class="divider"><span>◆</span></div>
                        <p class="label" style="margin-bottom:20px;">Preferencias</p>
                        <div class="form-group">
                            <label class="form-label">¿Cómo nos conociste?</label>
                            <select name="referido" class="form-control">
                                <option value="">Selecciona una opción</option>
                                <?php foreach(['Redes sociales','Referido de un amigo','Búsqueda en Google','Evento o feria','Publicidad','Otro'] as $r): ?>
                                <option><?= h($r) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Mensaje (opcional)</label>
                            <textarea name="mensaje" class="form-control" placeholder="¿En qué podemos ayudarte?"></textarea>
                        </div>
                    </div>

                    <!-- TÉRMINOS -->
                    <div class="divider"><span>◆</span></div>
                    <div class="form-group" style="display:flex;gap:12px;align-items:flex-start;">
                        <input type="checkbox" name="terminos" id="terminos" required style="margin-top:3px;accent-color:var(--gold-500);">
                        <label for="terminos" style="font-size:.85rem;color:var(--slate-400);cursor:pointer;">
                            Acepto los <a href="#" style="color:var(--gold-400);">Términos y Condiciones</a> y la 
                            <a href="#" style="color:var(--gold-400);">Política de Privacidad</a> de ComercialPro.
                        </label>
                    </div>

                    <button type="submit" class="btn btn-gold btn-lg" style="width:100%;justify-content:center;margin-top:8px;">
                        Completar Registro →
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
function setTipo(tipo) {
    document.getElementById('tipoInput').value = tipo;
    document.getElementById('secEvento').style.display    = tipo==='evento'    ? 'block':'none';
    document.getElementById('secProveedor').style.display = tipo==='proveedor' ? 'block':'none';
    document.getElementById('secCliente').style.display   = tipo==='cliente'   ? 'block':'none';
    const titles = { cliente:'Registro de Cliente', proveedor:'Registro de Proveedor', evento:'Registro para Evento' };
    document.getElementById('formTitle').textContent = titles[tipo];
    document.querySelectorAll('.filter-btn').forEach((b,i) => b.classList.toggle('active', ['cliente','proveedor','evento'][i]===tipo));
}
</script>

<?php include 'includes/footer.php'; ?>
