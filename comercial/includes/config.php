<?php
// ============================================================
//  CONFIGURACIÓN DE BASE DE DATOS  (MariaDB / Fedora Server)
// ============================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          
define('DB_PASS', '96430017');              
define('DB_NAME', 'comercial_db');
define('DB_PORT', 3306);

define('SITE_NAME', 'ComercialPro');
define('SITE_TAGLINE', 'Excelencia en Comercio');

// ============================================================
//  CONEXIÓN PDO
// ============================================================
function getDB(): ?PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            // Devuelve null silenciosamente para que la demo funcione sin DB
            die("Error BD: " . $e->getMessage());
        }
    }
    return $pdo;
}

// ============================================================
//  HELPERS
// ============================================================
function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatMoney(float $amount): string {
    return '$' . number_format($amount, 2, '.', ',');
}

function formatDate(string $date): string {
    $d = new DateTime($date);
    $months = ['Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
    return $d->format('d') . ' ' . $months[(int)$d->format('m') - 1] . ' ' . $d->format('Y');
}

// ============================================================
//  QUERIES  (las 3 consultas reales requeridas)
// ============================================================

/** Q1: Listar productos por categoría */
function getProductosPorCategoria(?string $categoria = null): array {
    $db = getDB();
    if (!$db) return getDemoProductos();
    $sql = "SELECT p.*, c.nombre AS categoria_nombre
            FROM productos p
            JOIN categorias c ON p.categoria_id = c.id
            WHERE p.activo = 1";
    $params = [];
    if ($categoria) { $sql .= " AND c.nombre = ?"; $params[] = $categoria; }
    $sql .= " ORDER BY c.nombre, p.nombre";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Q2: Consultar clientes registrados */
function getClientesRegistrados(): array {
    $db = getDB();
    if (!$db) return getDemoClientes();
    $stmt = $db->query("SELECT c.*, COUNT(p.id) AS total_pedidos,
                        COALESCE(SUM(p.total), 0) AS monto_total
                        FROM clientes c
                        LEFT JOIN pedidos p ON p.cliente_id = c.id
                        GROUP BY c.id ORDER BY c.apellido, c.nombre");
    return $stmt->fetchAll();
}

/** Q3: Mostrar proveedores activos */
function getProveedoresActivos(): array {
    $db = getDB();
    if (!$db) return getDemoProveedores();
    $stmt = $db->query("SELECT pv.*, COUNT(DISTINCT pr.id) AS total_productos
                        FROM proveedores pv
                        LEFT JOIN productos pr ON pr.proveedor_id = pv.id AND pr.activo = 1
                        WHERE pv.activo = 1
                        GROUP BY pv.id ORDER BY pv.empresa");
    return $stmt->fetchAll();
}

/** Q extra: Eventos próximos */
function getEventos(): array {
    $db = getDB();
    if (!$db) return getDemoEventos();
    $stmt = $db->query("SELECT e.*, COUNT(i.id) AS inscritos
                        FROM eventos e
                        LEFT JOIN inscripciones i ON i.evento_id = e.id
                        GROUP BY e.id ORDER BY e.fecha_inicio ASC");
    return $stmt->fetchAll();
}

/** Q extra: Stats para admin */
function getStats(): array {
    $db = getDB();
    if (!$db) return ['clientes'=>124,'productos'=>89,'pedidos'=>312,'proveedores'=>18];
    $stats = [];
    $stats['clientes']    = $db->query("SELECT COUNT(*) FROM clientes")->fetchColumn();
    $stats['productos']   = $db->query("SELECT COUNT(*) FROM productos WHERE activo=1")->fetchColumn();
    $stats['pedidos']     = $db->query("SELECT COUNT(*) FROM pedidos")->fetchColumn();
    $stats['proveedores'] = $db->query("SELECT COUNT(*) FROM proveedores WHERE activo=1")->fetchColumn();
    return $stats;
}

// ============================================================
//  DATOS DEMO (cuando no hay conexión a BD)
// ============================================================
function getDemoProductos(): array {
    return [
        ['id'=>1,'nombre'=>'Laptop UltraPro X1','precio'=>1299.99,'stock'=>45,'descripcion'=>'Laptop de alto rendimiento para profesionales.','categoria_nombre'=>'Tecnología','imagen'=>'laptop.jpg'],
        ['id'=>2,'nombre'=>'Monitor 4K Curvo','precio'=>649.99,'stock'=>28,'descripcion'=>'Pantalla curva 34" con resolución 4K.','categoria_nombre'=>'Tecnología','imagen'=>'monitor.jpg'],
        ['id'=>3,'nombre'=>'Teclado Mecánico RGB','precio'=>129.99,'stock'=>0,'descripcion'=>'Teclado gaming con switches Cherry MX.','categoria_nombre'=>'Tecnología','imagen'=>'teclado.jpg'],
        ['id'=>4,'nombre'=>'Silla Ergonómica Pro','precio'=>449.99,'stock'=>15,'descripcion'=>'Silla de oficina con soporte lumbar ajustable.','categoria_nombre'=>'Mobiliario','imagen'=>'silla.jpg'],
        ['id'=>5,'nombre'=>'Escritorio de Pie','precio'=>599.99,'stock'=>8,'descripcion'=>'Escritorio motorizado con altura regulable.','categoria_nombre'=>'Mobiliario','imagen'=>'escritorio.jpg'],
        ['id'=>6,'nombre'=>'Auriculares NC 700','precio'=>379.99,'stock'=>22,'descripcion'=>'Cancelación de ruido activa, autonomía 20h.','categoria_nombre'=>'Audio','imagen'=>'auriculares.jpg'],
        ['id'=>7,'nombre'=>'Altavoz Bluetooth MAX','precio'=>199.99,'stock'=>34,'descripcion'=>'Sonido 360° con graves profundos.','categoria_nombre'=>'Audio','imagen'=>'altavoz.jpg'],
        ['id'=>8,'nombre'=>'Papel Premium A4 (500h)','precio'=>12.99,'stock'=>200,'descripcion'=>'Papel de alta calidad 90g/m².','categoria_nombre'=>'Papelería','imagen'=>'papel.jpg'],
        ['id'=>9,'nombre'=>'Pack Bolígrafos Gel','precio'=>8.99,'stock'=>180,'descripcion'=>'Pack 12 bolígrafos de tinta gel negra.','categoria_nombre'=>'Papelería','imagen'=>'boligrafos.jpg'],
    ];
}

function getDemoClientes(): array {
    return [
        ['id'=>1,'nombre'=>'Carlos','apellido'=>'Mendoza','email'=>'c.mendoza@email.com','telefono'=>'+57 310 123 4567','ciudad'=>'Bogotá','total_pedidos'=>8,'monto_total'=>4520.00,'fecha_registro'=>'2024-01-15'],
        ['id'=>2,'nombre'=>'Laura','apellido'=>'Gómez','email'=>'l.gomez@email.com','telefono'=>'+57 315 234 5678','ciudad'=>'Medellín','total_pedidos'=>5,'monto_total'=>2310.50,'fecha_registro'=>'2024-02-20'],
        ['id'=>3,'nombre'=>'Andrés','apellido'=>'Ruiz','email'=>'a.ruiz@empresa.co','telefono'=>'+57 320 345 6789','ciudad'=>'Cali','total_pedidos'=>12,'monto_total'=>7890.75,'fecha_registro'=>'2023-11-05'],
        ['id'=>4,'nombre'=>'Sofía','apellido'=>'Torres','email'=>'s.torres@corp.com','telefono'=>'+57 301 456 7890','ciudad'=>'Barranquilla','total_pedidos'=>3,'monto_total'=>1240.00,'fecha_registro'=>'2024-03-10'],
        ['id'=>5,'nombre'=>'Miguel','apellido'=>'Castro','email'=>'m.castro@mail.co','telefono'=>'+57 311 567 8901','ciudad'=>'Bucaramanga','total_pedidos'=>9,'monto_total'=>5670.25,'fecha_registro'=>'2024-01-28'],
        ['id'=>6,'nombre'=>'Valentina','apellido'=>'Herrera','email'=>'v.herrera@biz.com','telefono'=>'+57 316 678 9012','ciudad'=>'Pereira','total_pedidos'=>6,'monto_total'=>3180.00,'fecha_registro'=>'2024-04-02'],
    ];
}

function getDemoProveedores(): array {
    return [
        ['id'=>1,'empresa'=>'TechWorld Colombia SAS','contacto'=>'Javier Morales','email'=>'ventas@techworld.co','telefono'=>'+57 601 234 5678','ciudad'=>'Bogotá','total_productos'=>24,'categoria'=>'Tecnología'],
        ['id'=>2,'empresa'=>'Muebles & Confort Ltda','contacto'=>'Patricia Vega','email'=>'info@mueblesconfort.co','telefono'=>'+57 604 345 6789','ciudad'=>'Medellín','total_productos'=>15,'categoria'=>'Mobiliario'],
        ['id'=>3,'empresa'=>'AudioPro Distribuciones','contacto'=>'Ricardo Pinto','email'=>'contacto@audiopro.co','telefono'=>'+57 602 456 7890','ciudad'=>'Cali','total_productos'=>18,'categoria'=>'Audio/Video'],
        ['id'=>4,'empresa'=>'Papelería Nacional SA','contacto'=>'Gloria Ríos','email'=>'pedidos@papnacional.co','telefono'=>'+57 607 567 8901','ciudad'=>'Bucaramanga','total_productos'=>42,'categoria'=>'Papelería'],
        ['id'=>5,'empresa'=>'Importadora Digital XYZ','contacto'=>'Hernán López','email'=>'h.lopez@importxyz.co','telefono'=>'+57 605 678 9012','ciudad'=>'Cartagena','total_productos'=>31,'categoria'=>'Electrónica'],
    ];
}

function getDemoEventos(): array {
    return [
        ['id'=>1,'titulo'=>'Feria Comercial 2025','descripcion'=>'El evento de negocios más grande del año. Conecta con cientos de empresas y expande tu red.','fecha_inicio'=>'2025-07-15','fecha_fin'=>'2025-07-17','lugar'=>'Centro de Convenciones Bogotá','capacidad'=>500,'inscritos'=>312,'precio'=>0.00,'tipo'=>'Feria'],
        ['id'=>2,'titulo'=>'Taller de Ventas Digitales','descripcion'=>'Aprende las mejores estrategias de e-commerce y ventas online para tu negocio.','fecha_inicio'=>'2025-06-10','fecha_fin'=>'2025-06-10','lugar'=>'Auditorio Empresarial, Medellín','capacidad'=>80,'inscritos'=>67,'precio'=>150000.00,'tipo'=>'Taller'],
        ['id'=>3,'titulo'=>'Conferencia de Liderazgo','descripcion'=>'Oradores internacionales compartirán su visión sobre el futuro del comercio y el liderazgo empresarial.','fecha_inicio'=>'2025-08-22','fecha_fin'=>'2025-08-23','lugar'=>'Hotel Dann Carlton, Bogotá','capacidad'=>200,'inscritos'=>145,'precio'=>350000.00,'tipo'=>'Conferencia'],
        ['id'=>4,'titulo'=>'Networking Empresarial Q3','descripcion'=>'Espacio exclusivo para conectar emprendedores y empresarios del sector.','fecha_inicio'=>'2025-09-05','fecha_fin'=>'2025-09-05','lugar'=>'Espacio Eje, Cali','capacidad'=>120,'inscritos'=>89,'precio'=>50000.00,'tipo'=>'Networking'],
    ];
}
