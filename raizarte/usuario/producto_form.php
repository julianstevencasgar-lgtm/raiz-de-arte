<?php
session_start();
include("../conexion.php");

if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "ADMIN") {
    header("Location: ../inicio.php");
    exit();
}

$producto = null;
$isEdit = false;
$id = 0;
$error = "";

// Cargar producto si se edita
if (isset($_GET['id']) && intval($_GET['id']) > 0) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM productos WHERE ID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $producto = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($producto) {
        $isEdit = true;
    } else {
        $error = "Producto no encontrado.";
        $id = 0;
    }
}

// Guardar (crear o actualizar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $isEdit = true;

        $stmt = $conn->prepare("SELECT * FROM productos WHERE ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $producto = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    $nombre       = trim($_POST['nombre'] ?? '');
    $precio       = floatval($_POST['precio'] ?? 0);
    $stock        = intval($_POST['stock'] ?? 0);
    $proveedor_id = !empty($_POST['proveedor_id']) ? intval($_POST['proveedor_id']) : null;
    $imagen       = $producto['IMAGEN'] ?? '';

    if ($nombre === '') {
        $error = "El nombre es obligatorio.";
    } else {
        // Subir imagen nueva
        if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
            $target_dir = "../Imagenes/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }
            $nombre_imagen = time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES['imagen']['name']));
            $target_file = $target_dir . $nombre_imagen;

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $target_file)) {
                if (!empty($producto['IMAGEN']) && file_exists($target_dir . $producto['IMAGEN'])) {
                    unlink($target_dir . $producto['IMAGEN']);
                }
                $imagen = $nombre_imagen;
            }
        }

        if ($isEdit && $id > 0) {
            // ACTUALIZAR
            $stmt = $conn->prepare("UPDATE productos SET NOMBRE=?, PRECIO=?, STOCK=?, PROVEEDOR_ID=?, IMAGEN=? WHERE ID=?");
            $stmt->bind_param("sdiisi", $nombre, $precio, $stock, $proveedor_id, $imagen, $id);
        } else {
            // INSERTAR
            $stmt = $conn->prepare("INSERT INTO productos (NOMBRE, PRECIO, STOCK, PROVEEDOR_ID, IMAGEN) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sdiis", $nombre, $precio, $stock, $proveedor_id, $imagen);
        }

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: productos_consulta.php?msg=success");
            exit();
        } else {
            $error = "Error al guardar: " . $conn->error;
        }
        $stmt->close();
    }

    // Si hubo error, mantener datos en el form
    $producto = [
        'NOMBRE' => $nombre,
        'PRECIO' => $precio,
        'STOCK' => $stock,
        'PROVEEDOR_ID' => $proveedor_id,
        'IMAGEN' => $imagen
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $isEdit ? 'Editar' : 'Nuevo' ?> Producto - RAÍZ DE ARTE</title>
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

        h1 { font-family: 'Cormorant Garamond', serif; font-weight: 600; }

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
            max-width: 640px;
            margin: 0 auto;
            padding: 40px 20px 60px;
            width: 100%;
        }

        .page-header {
            text-align: center;
            margin-bottom: 28px;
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
            font-size: 2.2rem;
            color: var(--dark);
        }

        .card {
            background: var(--white);
            border-radius: 12px;
            padding: 36px 32px;
            box-shadow: 0 4px 20px rgba(92, 70, 51, 0.07);
        }

        .error {
            background: #fdecea;
            color: #a94442;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            text-align: center;
        }

        label {
            display: block;
            margin-bottom: 6px;
            margin-top: 16px;
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--dark);
        }
        label:first-of-type { margin-top: 0; }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #e0d0b8;
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: 'Montserrat', sans-serif;
            background: var(--light);
            color: var(--text);
            transition: border-color 0.3s;
        }
        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
        }

        .img-actual {
            margin: 10px 0;
        }
        .img-actual img {
            max-width: 140px;
            border-radius: 8px;
            border: 1px solid #e8d9c8;
        }
        .img-actual p {
            font-size: 0.85rem;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .acciones {
            margin-top: 28px;
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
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
        .btn-guardar {
            background: var(--dark);
            color: var(--white);
        }
        .btn-guardar:hover { background: var(--primary); }
        .btn-cancelar {
            background: transparent;
            color: var(--dark);
            border: 1.5px solid #e0d0b8;
        }
        .btn-cancelar:hover {
            border-color: var(--dark);
            background: var(--white);
        }

        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.6);
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="announcement">
    Panel de administración · <span>RAÍZ DE ARTE</span>
</div>

<nav>
    <a href="../IndexProyecto.php" class="logo">RAÍZ <span>DE ARTE</span></a>
    <div>
        <a href="../dashboard_admin.php">Dashboard</a>
        <a href="productos_consulta.php">Productos</a>
        <a href="../cerrar_sesion.php">Cerrar Sesión</a>
    </div>
</nav>

<div class="main">
    <div class="page-header">
        <div class="subtitle">Administración</div>
        <h1><?= $isEdit ? 'Editar producto' : 'Nuevo producto' ?></h1>
    </div>

    <div class="card">
        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" action="">
            <?php if ($isEdit && $id > 0): ?>
                <input type="hidden" name="id" value="<?= $id ?>">
            <?php endif; ?>

            <label>Nombre del producto</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($producto['NOMBRE'] ?? '') ?>" required>

            <label>Precio ($)</label>
            <input type="number" name="precio" step="0.01" min="0" value="<?= htmlspecialchars($producto['PRECIO'] ?? '') ?>" required>

            <label>Stock</label>
            <input type="number" name="stock" min="0" value="<?= htmlspecialchars($producto['STOCK'] ?? 0) ?>" required>

            <label>Proveedor</label>
            <select name="proveedor_id">
                <option value="">Sin proveedor</option>
                <?php
                $proveedores = $conn->query("SELECT ID, NOMBRE FROM proveedores ORDER BY NOMBRE");
                while ($p = $proveedores->fetch_assoc()):
                ?>
                    <option value="<?= $p['ID'] ?>" <?= (isset($producto['PROVEEDOR_ID']) && $producto['PROVEEDOR_ID'] == $p['ID']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['NOMBRE']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Imagen del producto</label>
            <?php if (!empty($producto['IMAGEN'])): ?>
                <div class="img-actual">
                    <p>Imagen actual:</p>
                    <img src="../Imagenes/<?= htmlspecialchars($producto['IMAGEN']) ?>" alt="Imagen actual">
                </div>
            <?php endif; ?>
            <input type="file" name="imagen" accept="image/*">

            <div class="acciones">
                <button type="submit" class="btn btn-guardar">Guardar producto</button>
                <a href="productos_consulta.php" class="btn btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>