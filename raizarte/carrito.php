<?php
session_start();

if(!isset($_SESSION["id"])){
    header("Location: inicio.php");
    exit();
}

// Normalizar carrito (convertir strings antiguos a arrays con cantidad)
if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    foreach($_SESSION['carrito'] as $index => $item) {
        if (is_string($item)) {
            $_SESSION['carrito'][$index] = [
                'nombre' => $item,
                'cantidad' => 1
            ];
        }
    }
}

// Vaciar carrito
if (isset($_POST['vaciar'])) {
    $_SESSION['carrito'] = [];
}

// Eliminar producto
if (isset($_POST['eliminar'])) {
    $index = $_POST['index'];
    if (isset($_SESSION['carrito'][$index])) {
        unset($_SESSION['carrito'][$index]);
        $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    }
}

// Actualizar cantidad
if (isset($_POST['actualizar_cantidad'])) {
    $index = $_POST['index'];
    $cantidad = max(1, intval($_POST['cantidad']));
    if (isset($_SESSION['carrito'][$index])) {
        $_SESSION['carrito'][$index]['cantidad'] = $cantidad;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - RAÍZ DE ARTE</title>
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
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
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
            padding: 16px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(212, 175, 136, 0.25);
        }
        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--dark);
            text-decoration: none;
            letter-spacing: 2px;
        }
        .logo span { color: var(--primary); }
        nav a {
            color: var(--dark);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-left: 18px;
        }
        nav a:hover { color: var(--primary); }

        .main {
            flex: 1;
            max-width: 900px;
            margin: 0 auto;
            padding: 40px 20px 60px;
            width: 100%;
        }

        .page-header {
            text-align: center;
            margin-bottom: 35px;
        }
        .page-header .subtitle {
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 500;
        }
        .page-header h1 {
            font-size: 2.4rem;
            color: var(--dark);
        }

        .vacio {
            text-align: center;
            padding: 70px 20px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(92, 70, 51, 0.06);
        }
        .vacio p {
            font-size: 1.1rem;
            color: var(--muted);
            margin-bottom: 24px;
        }
        .btn {
            display: inline-block;
            padding: 12px 28px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.3s;
        }
        .btn-primary {
            background: var(--dark);
            color: var(--white);
        }
        .btn-primary:hover { background: var(--primary); }
        .btn-outline {
            background: transparent;
            color: var(--dark);
            border: 1.5px solid #e0d0b8;
        }
        .btn-outline:hover {
            border-color: var(--dark);
            background: var(--white);
        }
        .btn-danger {
            background: #c0392b;
            color: var(--white);
            padding: 8px 16px;
            font-size: 0.78rem;
        }
        .btn-danger:hover { background: #a93226; }

        .carrito-item {
            background: var(--white);
            padding: 20px;
            margin-bottom: 14px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 4px 15px rgba(92, 70, 51, 0.06);
        }
        .carrito-item img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            background: var(--cream);
            flex-shrink: 0;
        }
        .item-info {
            flex: 1;
        }
        .item-info strong {
            display: block;
            color: var(--dark);
            margin-bottom: 4px;
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.25rem;
        }
        .item-info .precio-unit {
            font-size: 0.9rem;
            color: var(--muted);
        }
        .cantidad {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 10px;
        }
        .cantidad label {
            font-size: 0.8rem;
            color: var(--muted);
        }
        .cantidad input {
            width: 60px;
            text-align: center;
            padding: 7px;
            border: 1.5px solid #e0d0b8;
            border-radius: 8px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.9rem;
            color: var(--text);
        }
        .cantidad input:focus {
            outline: none;
            border-color: var(--primary);
        }
        .item-subtotal {
            text-align: right;
            min-width: 110px;
        }
        .item-subtotal strong {
            display: block;
            font-size: 1.1rem;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .resumen {
            background: var(--white);
            border-radius: 12px;
            padding: 28px;
            margin-top: 28px;
            box-shadow: 0 4px 18px rgba(92, 70, 51, 0.06);
        }
        .resumen-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.3rem;
            color: var(--dark);
            margin-bottom: 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid #e8d9c8;
        }
        .resumen-total span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--primary);
        }
        .acciones {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            flex-wrap: wrap;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(61, 46, 34, 0.65);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .modal-content {
            background: var(--white);
            padding: 36px 30px;
            border-radius: 14px;
            max-width: 420px;
            width: 100%;
            text-align: center;
        }
        .modal-content h2 {
            font-size: 1.7rem;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .modal-content > p {
            color: var(--muted);
            font-size: 0.95rem;
            margin-bottom: 22px;
        }
        .metodos {
            display: grid;
            gap: 10px;
            margin-bottom: 20px;
        }
        .metodo-btn {
            padding: 14px;
            border: 1.5px solid #e0d0b8;
            background: var(--light);
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            color: var(--dark);
            transition: all 0.25s;
        }
        .metodo-btn:hover {
            border-color: var(--primary);
            background: var(--cream);
        }

        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.6);
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
        }

        @media (max-width: 600px) {
            .carrito-item {
                flex-wrap: wrap;
            }
            .item-subtotal {
                width: 100%;
                text-align: left;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            .acciones {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="announcement">
    Envío gratis en compras mayores a <span>$80.000</span> · Aretes 2x1 todos los viernes
</div>

<nav>
    <a href="index.php" class="logo">RAÍZ <span>DE ARTE</span></a>
    <div>
        <a href="catalogo.php">Catálogo</a>
        <a href="cerrar_sesion.php">Cerrar Sesión</a>
    </div>
</nav>

<div class="main">
    <div class="page-header">
        <div class="subtitle">Pedido</div>
        <h1>Tu Carrito</h1>
    </div>

    <?php if (empty($_SESSION['carrito'])): ?>
        <div class="vacio">
            <p>Tu carrito está vacío</p>
            <a href="catalogo.php" class="btn btn-primary">Ir al catálogo</a>
        </div>
    <?php else: ?>
        <?php 
        $total = 0;
        foreach($_SESSION['carrito'] as $index => $item): 
            $producto = $item['nombre'] ?? $item;
            $cantidad = $item['cantidad'] ?? 1;
            $precio = 25000;
            $subtotal = $precio * $cantidad;
            $total += $subtotal;
        ?>
            <div class="carrito-item">
                <img src="Imagenes/logo.png" alt="<?= htmlspecialchars($producto) ?>">
                <div class="item-info">
                    <strong><?= htmlspecialchars($producto) ?></strong>
                    <span class="precio-unit">$<?= number_format($precio, 0, ',', '.') ?> c/u</span>
                    <div class="cantidad">
                        <form method="POST" style="display:flex; align-items:center; gap:8px;">
                            <label>Cant.</label>
                            <input type="hidden" name="index" value="<?= $index ?>">
                            <input type="number" name="cantidad" value="<?= $cantidad ?>" min="1" 
                                   onchange="this.form.submit()">
                            <input type="hidden" name="actualizar_cantidad" value="1">
                        </form>
                    </div>
                </div>
                <div class="item-subtotal">
                    <strong>$<?= number_format($subtotal, 0, ',', '.') ?></strong>
                    <form method="POST">
                        <input type="hidden" name="index" value="<?= $index ?>">
                        <button type="submit" name="eliminar" class="btn btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="resumen">
            <div class="resumen-total">
                Total a pagar
                <span>$<?= number_format($total, 0, ',', '.') ?></span>
            </div>
            <div class="acciones">
                <form method="POST">
                    <button type="submit" name="vaciar" class="btn btn-outline">Vaciar carrito</button>
                </form>
                <button onclick="mostrarModalPago()" class="btn btn-primary">Proceder a pagar</button>
            </div>
        </div>
    <?php endif; ?>
</div>

<div id="modalPago" class="modal">
    <div class="modal-content">
        <h2>Método de pago</h2>
        <p>Selecciona cómo quieres pagar tu pedido</p>
        
        <div class="metodos">
            <button class="metodo-btn" onclick="seleccionarPago('Nequi')">Nequi</button>
            <button class="metodo-btn" onclick="seleccionarPago('DaviPlata')">DaviPlata</button>
            <button class="metodo-btn" onclick="seleccionarPago('Efecty')">Efecty</button>
            <button class="metodo-btn" onclick="seleccionarPago('Transferencia')">Transferencia bancaria</button>
            <button class="metodo-btn" onclick="seleccionarPago('Contraentrega')">Pago contra entrega</button>
        </div>
        
        <button onclick="cerrarModal()" class="btn btn-outline">Cancelar</button>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

<script>
function mostrarModalPago() {
    document.getElementById('modalPago').style.display = 'flex';
}
function cerrarModal() {
    document.getElementById('modalPago').style.display = 'none';
}
function seleccionarPago(metodo) {
    cerrarModal();
    alert('Has elegido pagar con ' + metodo + '.\n\nEn la próxima versión conectaremos la pasarela real.');
}
</script>

</body>
</html>