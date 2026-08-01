<?php
session_start();
include("conexion.php");

if(!isset($_SESSION["id"])){
    header("Location: inicio.php");
    exit();
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if (!empty($_SESSION['carrito'])) {
    foreach($_SESSION['carrito'] as $i => $item) {
        if (is_string($item)) {
            $_SESSION['carrito'][$i] = ['nombre' => $item, 'cantidad' => 1, 'precio' => 25000];
        }
    }
}

if (isset($_POST['agregar'])) {
    $nombre = trim($_POST['producto'] ?? '');
    $precio = floatval($_POST['precio'] ?? 25000);
    $cantidad = max(1, intval($_POST['cantidad'] ?? 1));

    if ($nombre !== '') {
        $encontrado = false;
        foreach ($_SESSION['carrito'] as $i => $item) {
            if (($item['nombre'] ?? '') === $nombre) {
                $_SESSION['carrito'][$i]['cantidad'] += $cantidad;
                $encontrado = true;
                break;
            }
        }
        if (!$encontrado) {
            $_SESSION['carrito'][] = [
                'nombre' => $nombre,
                'cantidad' => $cantidad,
                'precio' => $precio
            ];
        }
    }
    header("Location: catalogo.php");
    exit();
}

if (isset($_POST['quitar_lateral'])) {
    $index = intval($_POST['index'] ?? -1);
    if (isset($_SESSION['carrito'][$index])) {
        unset($_SESSION['carrito'][$index]);
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    }
    header("Location: catalogo.php");
    exit();
}

$carrito = $_SESSION['carrito'];
$totalCarrito = 0;
$itemsCarrito = 0;
foreach ($carrito as $item) {
    $totalCarrito += ($item['precio'] ?? 25000) * ($item['cantidad'] ?? 1);
    $itemsCarrito += ($item['cantidad'] ?? 1);
}

// UNA sola consulta — sin duplicar
$productos = [];
$sql = "SELECT ID, NOMBRE, PRECIO, STOCK, IMAGEN FROM productos ORDER BY NOMBRE ASC";
$resultado = $conn->query($sql);
if ($resultado) {
    while ($row = $resultado->fetch_assoc()) {
        $nombreLower = strtolower($row['NOMBRE']);
        if (strpos($nombreLower, 'arete') !== false) {
            $cat = 'aretes';
        } elseif (strpos($nombreLower, 'manilla') !== false || strpos($nombreLower, 'pulsera') !== false) {
            $cat = 'manillas';
        } else {
            $cat = 'otros';
        }
        $productos[] = [
            'id'     => $row['ID'],
            'nombre' => $row['NOMBRE'],
            'precio' => floatval($row['PRECIO']),
            'stock'  => intval($row['STOCK']),
            'img'    => $row['IMAGEN'] ?? '',
            'cat'    => $cat
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - RAÍZ DE ARTE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #D4AF88;
            --secondary: #C9A46B;
            --dark: #5C4633;
            --darker: #3d2e22;
            --light: #f8f4ef;
            --cream: #f0e5d8;
            --white: #ffffff;
            --text: #4a3b2f;
            --muted: #8a7a6a;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--light);
            color: var(--text);
            line-height: 1.5;
        }
        h1, h2, h3 { font-family: 'Cormorant Garamond', serif; font-weight: 600; }
        .announcement {
            background: var(--darker);
            color: var(--white);
            text-align: center;
            padding: 10px 20px;
            font-size: 0.8rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 500;
        }
        .announcement span { color: var(--primary); }
        nav {
            background: var(--white);
            padding: 14px 4%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(212, 175, 136, 0.25);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--dark);
            text-decoration: none;
            letter-spacing: 2px;
        }
        .logo span { color: var(--primary); }
        .nav-user { font-size: 0.8rem; color: var(--muted); }
        .nav-links { display: flex; align-items: center; gap: 4px; }
        .nav-links a {
            color: var(--dark);
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            padding: 8px 12px;
        }
        .nav-links a:hover { color: var(--primary); }
        .btn-nav {
            background: var(--dark);
            color: var(--white) !important;
            border-radius: 30px;
            padding: 8px 16px !important;
        }
        .btn-nav:hover { background: var(--primary); }
        .layout {
            display: flex;
            max-width: 1400px;
            margin: 0 auto;
            min-height: calc(100vh - 120px);
        }
        .contenido {
            flex: 1;
            padding: 30px 3% 50px;
            min-width: 0;
        }
        .page-header { text-align: center; margin-bottom: 20px; }
        .page-header .subtitle {
            font-size: 0.72rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 8px;
            font-weight: 500;
        }
        .page-header h1 {
            font-size: 2.3rem;
            color: var(--dark);
            margin-bottom: 6px;
        }
        .page-header p { color: var(--muted); font-size: 0.9rem; }
        .search-bar {
            max-width: 480px;
            margin: 18px auto 16px;
        }

        .btn-crear-manilla {
            display: inline-block;
            padding: 9px 20px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            text-decoration: none;
            background: var(--dark);
            color: var(--white);
            transition: all 0.25s;
            font-family: 'Montserrat', sans-serif;
        }
       .btn-crear-manilla:hover {
            background: var(--primary);
        }

        .search-bar input {
            width: 100%;
            padding: 12px 18px;
            border: 1.5px solid #e0d0b8;
            border-radius: 50px;
            font-size: 0.9rem;
            font-family: 'Montserrat', sans-serif;
            background: var(--white);
            outline: none;
        }
        .search-bar input:focus { border-color: var(--primary); }
        .filtro-categorias {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .filtro-btn {
            padding: 9px 20px;
            border: 1.5px solid var(--primary);
            background: var(--white);
            color: var(--dark);
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.25s;
        }
        .filtro-btn.activo,
        .filtro-btn:hover {
            background: var(--dark);
            color: var(--white);
            border-color: var(--dark);
        }
        .productos {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 20px;
        }
        .producto {
            background: var(--white);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(92, 70, 51, 0.07);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .producto:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(92, 70, 51, 0.12);
        }
        .producto img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: var(--cream);
        }
        .producto-info {
            padding: 16px;
            text-align: left;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .producto-info h3 {
            font-size: 1.1rem;
            color: var(--dark);
            margin-bottom: 8px;
            line-height: 1.3;
        }
        .meta {
            font-size: 0.82rem;
            color: var(--muted);
            margin-bottom: 4px;
        }
        .meta span { color: var(--text); }
        .precio {
            font-size: 1.25rem;
            font-weight: 600;
            color: #5C4633;
            margin: 10px 0 14px;
        }
        .form-agregar {
            display: flex;
            gap: 8px;
            align-items: center;
            margin-top: auto;
        }
        .form-agregar input[type="number"] {
            width: 52px;
            padding: 9px 6px;
            border: 1.5px solid #e0d0b8;
            border-radius: 8px;
            text-align: center;
            font-size: 0.9rem;
            font-family: 'Montserrat', sans-serif;
        }
        .form-agregar input:focus {
            outline: none;
            border-color: var(--primary);
        }
        .btn-agregar {
            flex: 1;
            background: #5C4633;
            color: var(--white);
            border: none;
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: background 0.25s;
        }
        .btn-agregar:hover { background: #D4AF88; }
        .btn-agregar:disabled { background: #aaa; cursor: not-allowed; }
        .panel-carrito {
            width: 300px;
            flex-shrink: 0;
            background: var(--white);
            border-left: 1px solid rgba(212, 175, 136, 0.3);
            position: sticky;
            top: 70px;
            height: calc(100vh - 70px);
            display: flex;
            flex-direction: column;
            box-shadow: -4px 0 20px rgba(92, 70, 51, 0.06);
        }
        .panel-header {
            padding: 18px 18px 14px;
            border-bottom: 1px solid #e8d9c8;
        }
        .panel-header h3 { font-size: 1.25rem; color: var(--dark); }
        .panel-header span { font-size: 0.8rem; color: var(--muted); }
        .panel-items {
            flex: 1;
            overflow-y: auto;
            padding: 12px 14px;
        }
        .panel-vacio {
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
            padding: 40px 10px;
        }
        .panel-item {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
            padding: 12px 0;
            border-bottom: 1px solid #f0e8dc;
        }
        .panel-item-info { flex: 1; min-width: 0; }
        .panel-item-info strong {
            display: block;
            font-size: 0.85rem;
            color: var(--dark);
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .panel-item-info small {
            font-size: 0.78rem;
            color: var(--muted);
        }
        .panel-item-precio {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--dark);
            white-space: nowrap;
        }
        .btn-quitar {
            background: none;
            border: none;
            color: #c0392b;
            cursor: pointer;
            font-size: 0.75rem;
            padding: 0;
            margin-top: 4px;
            font-family: 'Montserrat', sans-serif;
        }
        .btn-quitar:hover { text-decoration: underline; }
        .panel-footer {
            padding: 16px 18px;
            border-top: 1px solid #e8d9c8;
            background: var(--light);
        }
        .panel-total {
            display: flex;
            justify-content: space-between;
            margin-bottom: 14px;
            font-size: 1rem;
            color: var(--dark);
        }
        .panel-total strong {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            color: var(--primary);
        }
        .btn-proceder {
            display: block;
            width: 100%;
            text-align: center;
            background: var(--dark);
            color: var(--white);
            padding: 13px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            transition: background 0.25s;
        }
        .btn-proceder:hover { background: var(--primary); }
        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.6);
            text-align: center;
            padding: 28px 20px;
            font-size: 0.85rem;
        }
        footer p { margin: 4px 0; }
        .toggle-carrito {
            display: none;
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 200;
            background: var(--dark);
            color: var(--white);
            border: none;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            font-size: 1.3rem;
            cursor: pointer;
            box-shadow: 0 6px 20px rgba(0,0,0,0.2);
            align-items: center;
            justify-content: center;
        }
        .badge-carrito {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #c0392b;
            color: white;
            font-size: 0.7rem;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        .overlay-carrito {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.4);
            z-index: 250;
        }
        .overlay-carrito.visible { display: block; }
        .vacio-cat {
            text-align: center;
            color: var(--muted);
            padding: 40px;
            grid-column: 1 / -1;
        }
        @media (max-width: 900px) {
            .panel-carrito {
                position: fixed;
                right: 0;
                top: 0;
                height: 100vh;
                z-index: 300;
                transform: translateX(100%);
                transition: transform 0.3s ease;
                width: 300px;
            }
            .panel-carrito.abierto { transform: translateX(0); }
            .toggle-carrito { display: flex; }
        }
        @media (max-width: 600px) {
            .page-header h1 { font-size: 1.9rem; }
            .productos { grid-template-columns: 1fr 1fr; gap: 12px; }
            .producto img { height: 160px; }
            .producto-info { padding: 12px; }
            .producto-info h3 { font-size: 0.95rem; }
            .precio { font-size: 1.05rem; }
            .btn-agregar { font-size: 0.72rem; padding: 8px; }
        }
    </style>
</head>
<body>

<div class="announcement">
    Envío gratis en compras mayores a <span>$80.000</span> · Aretes 2x1 todos los viernes
</div>

<nav>
    <div>
        <a href="index.php" class="logo">RAÍZ <span>DE ARTE</span></a>
        <div class="nav-user">Hola, <?= htmlspecialchars($_SESSION["usuario"] ?? 'Usuario') ?></div>
    </div>
    <div class="nav-links">
        <a href="dash_usuario.php">Perfil</a>
        <a href="IndexProyecto.php">Inicio</a>
        <a href="carrito.php">Carrito (<?= $itemsCarrito ?>)</a>
        <a href="cerrar_sesion.php" class="btn-nav">Cerrar Sesión</a>
    </div>
</nav>

<div class="layout">
    <div class="contenido">
        <div class="page-header">
            <div class="subtitle">Colección</div>
            <h1>Nuestro Catálogo</h1>
            <p>Manillas y aretes hechos a mano con tradición y energía positiva</p>
        </div>

        <div class="search-bar">
            <input type="text" id="busqueda" placeholder="Buscar por nombre..." onkeyup="filtrarProductos()">
        </div>

        <div class="filtro-categorias">
    <button class="filtro-btn activo" onclick="filtrarCategoria('todos')">Todos</button>
    <button class="filtro-btn" onclick="filtrarCategoria('aretes')">Aretes</button>
    <button class="filtro-btn" onclick="filtrarCategoria('manillas')">Manillas</button>
    <a href="personalizar.php" class="btn-crear-manilla">Crea tu manilla</a>
</div>

        <div class="productos" id="lista-productos">
            <?php if (empty($productos)): ?>
                <p class="vacio-cat">No hay productos registrados aún. Agrégalos desde el panel de administración.</p>
            <?php else: ?>
                <?php foreach ($productos as $prod):
                    $stock = max(0, $prod['stock']);
                    $img = !empty($prod['img']) ? 'Imagenes/' . htmlspecialchars($prod['img']) : 'Imagenes/logo.png';
                    $catLabel = $prod['cat'] === 'aretes' ? 'Aretes' : ($prod['cat'] === 'manillas' ? 'Manillas' : 'General');
                ?>
                <div class="producto" data-categoria="<?= $prod['cat'] ?>" data-nombre="<?= htmlspecialchars($prod['nombre']) ?>">
                    <img src="<?= $img ?>" onerror="this.src='Imagenes/logo.png'" alt="<?= htmlspecialchars($prod['nombre']) ?>">
                    <div class="producto-info">
                        <h3><?= htmlspecialchars($prod['nombre']) ?></h3>
                        <div class="meta">Categoría: <span><?= $catLabel ?></span></div>
                        <div class="meta">Disponibles: <span><?= $stock ?></span></div>
                        <div class="precio">$ <?= number_format($prod['precio'], 0, ',', '.') ?></div>
                        <form method="POST" class="form-agregar">
                            <input type="hidden" name="producto" value="<?= htmlspecialchars($prod['nombre']) ?>">
                            <input type="hidden" name="precio" value="<?= $prod['precio'] ?>">
                            <input type="number" name="cantidad" value="1" min="1" max="<?= max(1, $stock) ?>" <?= $stock < 1 ? 'disabled' : '' ?>>
                            <button type="submit" name="agregar" class="btn-agregar" <?= $stock < 1 ? 'disabled' : '' ?>>
                                <?= $stock < 1 ? 'Agotado' : 'Agregar al carrito' ?>
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <aside class="panel-carrito" id="panelCarrito">
        <div class="panel-header">
            <h3>Tu compra</h3>
            <span><?= $itemsCarrito ?> producto<?= $itemsCarrito != 1 ? 's' : '' ?></span>
        </div>
        <div class="panel-items">
            <?php if (empty($carrito)): ?>
                <div class="panel-vacio">Aún no has agregado productos</div>
            <?php else: ?>
                <?php foreach ($carrito as $i => $item):
                    $sub = ($item['precio'] ?? 25000) * ($item['cantidad'] ?? 1);
                ?>
                <div class="panel-item">
                    <div class="panel-item-info">
                        <strong><?= htmlspecialchars($item['nombre']) ?></strong>
                        <small>x<?= $item['cantidad'] ?> · $<?= number_format($item['precio'] ?? 25000, 0, ',', '.') ?></small>
                        <form method="POST">
                            <input type="hidden" name="index" value="<?= $i ?>">
                            <button type="submit" name="quitar_lateral" class="btn-quitar">Quitar</button>
                        </form>
                    </div>
                    <div class="panel-item-precio">$<?= number_format($sub, 0, ',', '.') ?></div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="panel-footer">
            <div class="panel-total">
                Total
                <strong>$<?= number_format($totalCarrito, 0, ',', '.') ?></strong>
            </div>
            <a href="carrito.php" class="btn-proceder">Proceder al carrito</a>
        </div>
    </aside>
</div>

<div class="overlay-carrito" id="overlayCarrito" onclick="cerrarPanel()"></div>
<button class="toggle-carrito" onclick="abrirPanel()" aria-label="Ver carrito">
    🛒
    <?php if ($itemsCarrito > 0): ?>
        <span class="badge-carrito"><?= $itemsCarrito ?></span>
    <?php endif; ?>
</button>

<footer>
    <p>&copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.</p>
    <p>Calle 123 #45-67, Bogotá · raizdearte4@gmail.com</p>
</footer>

<script>
let categoriaActual = 'todos';

function filtrarCategoria(cat) {
    categoriaActual = cat;
    document.querySelectorAll('.filtro-btn').forEach(b => b.classList.remove('activo'));
    event.currentTarget.classList.add('activo');
    filtrarProductos();
}

function filtrarProductos() {
    const texto = document.getElementById('busqueda').value.toLowerCase().trim();
    document.querySelectorAll('.producto').forEach(producto => {
        const nombre = producto.getAttribute('data-nombre').toLowerCase();
        const categoria = producto.getAttribute('data-categoria');
        const okBusqueda = texto === '' || nombre.includes(texto);
        const okCat = categoriaActual === 'todos' || categoria === categoriaActual;
        producto.style.display = (okBusqueda && okCat) ? 'flex' : 'none';
    });
}

function abrirPanel() {
    document.getElementById('panelCarrito').classList.add('abierto');
    document.getElementById('overlayCarrito').classList.add('visible');
}
function cerrarPanel() {
    document.getElementById('panelCarrito').classList.remove('abierto');
    document.getElementById('overlayCarrito').classList.remove('visible');
}
</script>

</body>
</html>