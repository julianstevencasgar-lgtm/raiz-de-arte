<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id"])) {
    header("Location: inicio.php");
    exit();
}

$uid = intval($_SESSION["id"]);
$mensaje = "";
$tipo = "";

// Cargar usuario
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE ID = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: cerrar_sesion.php");
    exit();
}

// ========== GUARDAR PERFIL ==========
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["guardar_perfil"])) {
    $nombre      = trim($_POST["nombre"] ?? "");
    $direccion   = trim($_POST["direccion"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $foto        = $user["FOTO"] ?? "";

    if ($nombre === "" || $email === "") {
        $mensaje = "Nombre y correo son obligatorios.";
        $tipo = "error";
    } else {
        // Subir foto
        if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] === 0) {
            $dir = "Imagenes/perfiles/";
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            $nombreFoto = "user_" . $uid . "_" . time() . "_" . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES["foto"]["name"]));
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $dir . $nombreFoto)) {
                if (!empty($foto) && file_exists($dir . $foto)) {
                    @unlink($dir . $foto);
                }
                $foto = $nombreFoto;
            }
        }

        $stmt = $conn->prepare("UPDATE usuarios SET NOMBRE=?, DIRECCION=?, EMAIL=?, DESCRIPCION=?, FOTO=? WHERE ID=?");
        $stmt->bind_param("sssssi", $nombre, $direccion, $email, $descripcion, $foto, $uid);
        if ($stmt->execute()) {
            $_SESSION["usuario"] = $nombre;
            $mensaje = "Perfil actualizado correctamente.";
            $tipo = "success";
            // Recargar datos
            $user["NOMBRE"] = $nombre;
            $user["DIRECCION"] = $direccion;
            $user["EMAIL"] = $email;
            $user["DESCRIPCION"] = $descripcion;
            $user["FOTO"] = $foto;
        } else {
            $mensaje = "Error al guardar el perfil.";
            $tipo = "error";
        }
        $stmt->close();
    }
}

// ========== AGREGAR FAVORITO ==========
if (isset($_POST["add_fav"])) {
    $pid = intval($_POST["producto_id"] ?? 0);
    if ($pid > 0) {
        $stmt = $conn->prepare("INSERT IGNORE INTO favoritos (USUARIO_ID, PRODUCTO_ID) VALUES (?, ?)");
        $stmt->bind_param("ii", $uid, $pid);
        $stmt->execute();
        $stmt->close();
        $mensaje = "Producto agregado a favoritos.";
        $tipo = "success";
    }
}

// ========== QUITAR FAVORITO ==========
if (isset($_POST["del_fav"])) {
    $pid = intval($_POST["producto_id"] ?? 0);
    if ($pid > 0) {
        $stmt = $conn->prepare("DELETE FROM favoritos WHERE USUARIO_ID=? AND PRODUCTO_ID=?");
        $stmt->bind_param("ii", $uid, $pid);
        $stmt->execute();
        $stmt->close();
        $mensaje = "Producto quitado de favoritos.";
        $tipo = "success";
    }
}

// Favoritos del usuario
$favoritos = [];
$favIds = [];
$sqlFav = "SELECT p.ID, p.NOMBRE, p.PRECIO, p.IMAGEN, p.CATEGORIA, p.STOCK
           FROM favoritos f
           INNER JOIN productos p ON p.ID = f.PRODUCTO_ID
           WHERE f.USUARIO_ID = ?
           ORDER BY p.NOMBRE";
$stmt = $conn->prepare($sqlFav);
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
while ($row = $res->fetch_assoc()) {
    $favoritos[] = $row;
    $favIds[] = $row["ID"];
}
$stmt->close();

// Todos los productos (para elegir favoritos)
$productos = [];
$res = $conn->query("SELECT ID, NOMBRE, PRECIO, IMAGEN, CATEGORIA, STOCK FROM productos WHERE ESTADO = 1 ORDER BY NOMBRE");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $productos[] = $row;
    }
}

$editMode = isset($_GET["editar"]) && $_GET["editar"] == "1";
$fotoUrl = !empty($user["FOTO"]) ? "Imagenes/perfiles/" . htmlspecialchars($user["FOTO"]) : "Imagenes/logo.png";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Panel - RAÍZ DE ARTE</title>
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
            margin-left: 16px;
        }
        nav a:hover { color: var(--primary); }

        .main {
            flex: 1;
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px 60px;
            width: 100%;
        }
        .page-header {
            text-align: center;
            margin-bottom: 32px;
        }
        .page-header .subtitle {
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 8px;
        }
        .page-header h1 {
            font-size: 2.4rem;
            color: var(--dark);
        }

        .mensaje {
            text-align: center;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.9rem;
        }
        .success { background: #e8f5e9; color: #2e7d32; }
        .error { background: #fdecea; color: #a94442; }

        .grid {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 28px;
            align-items: start;
        }

        .card {
            background: var(--white);
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 4px 20px rgba(92, 70, 51, 0.07);
            margin-bottom: 24px;
        }
        .card h2 {
            font-size: 1.5rem;
            color: var(--dark);
            margin-bottom: 18px;
        }

        .perfil-foto {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--cream);
            display: block;
            margin: 0 auto 16px;
            border: 3px solid var(--primary);
        }
        .perfil-nombre {
            text-align: center;
            font-size: 1.4rem;
            color: var(--dark);
            margin-bottom: 4px;
        }
        .perfil-email {
            text-align: center;
            font-size: 0.85rem;
            color: var(--muted);
            margin-bottom: 16px;
        }
        .perfil-desc {
            font-size: 0.9rem;
            color: var(--muted);
            text-align: center;
            margin-bottom: 18px;
            line-height: 1.6;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0e8dc;
            font-size: 0.9rem;
            gap: 12px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-row .lbl { color: var(--muted); text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.5px; }
        .info-row .val { color: var(--dark); font-weight: 500; text-align: right; }

        label {
            display: block;
            margin: 14px 0 6px;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--dark);
        }
        label:first-of-type { margin-top: 0; }
        input, textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e0d0b8;
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: 'Montserrat', sans-serif;
            background: var(--light);
            color: var(--text);
        }
        input:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
        }
        textarea { min-height: 90px; resize: vertical; }

        .btn {
            display: inline-block;
            padding: 11px 24px;
            border-radius: 50px;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.25s;
        }
        .btn-primary { background: var(--dark); color: var(--white); }
        .btn-primary:hover { background: var(--primary); }
        .btn-outline {
            background: transparent;
            color: var(--dark);
            border: 1.5px solid #e0d0b8;
        }
        .btn-outline:hover { border-color: var(--dark); }
        .btn-sm {
            padding: 7px 14px;
            font-size: 0.75rem;
        }
        .btn-danger { background: #c0392b; color: white; }
        .btn-danger:hover { background: #a93226; }
        .acciones { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin-top: 18px; }

        .fav-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 16px;
        }
        .fav-card {
            background: var(--light);
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            border: 1px solid #e8d9c8;
        }
        .fav-card img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            background: var(--cream);
        }
        .fav-card .body { padding: 12px 10px; }
        .fav-card h4 {
            font-size: 0.95rem;
            color: var(--dark);
            margin-bottom: 4px;
            font-family: 'Cormorant Garamond', serif;
        }
        .fav-card .precio {
            font-size: 0.85rem;
            color: var(--secondary);
            margin-bottom: 10px;
        }

        .vacio {
            text-align: center;
            color: var(--muted);
            padding: 30px;
            font-size: 0.95rem;
        }

        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.6);
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
        }

        @media (max-width: 800px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="announcement">
    Mi cuenta · <span>RAÍZ DE ARTE</span>
</div>

<nav>
    <a href="IndexProyecto.php" class="logo">RAÍZ <span>DE ARTE</span></a>
    <div>
        <a href="catalogo.php">Catálogo</a>
        <a href="carrito.php">Carrito</a>
        <a href="cerrar_sesion.php">Cerrar Sesión</a>
    </div>
</nav>

<div class="main">
    <div class="page-header">
        <div class="subtitle">Cuenta</div>
        <h1>Mi panel</h1>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="mensaje <?= $tipo ?>"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <div class="grid">
        <!-- COLUMNA PERFIL -->
        <div>
            <div class="card">
                <?php if (!$editMode): ?>
                    <img src="<?= $fotoUrl ?>" alt="Foto de perfil" class="perfil-foto" onerror="this.src='Imagenes/logo.png'">
                    <div class="perfil-nombre"><?= htmlspecialchars($user["NOMBRE"]) ?></div>
                    <div class="perfil-email"><?= htmlspecialchars($user["EMAIL"]) ?></div>
                    <?php if (!empty($user["DESCRIPCION"])): ?>
                        <p class="perfil-desc"><?= nl2br(htmlspecialchars($user["DESCRIPCION"])) ?></p>
                    <?php else: ?>
                        <p class="perfil-desc">Sin descripción aún.</p>
                    <?php endif; ?>

                    <div class="info-row">
                        <span class="lbl">Dirección</span>
                        <span class="val"><?= htmlspecialchars($user["DIRECCION"] ?? "No registrada") ?></span>
                    </div>
                    <div class="info-row">
                        <span class="lbl">Rol</span>
                        <span class="val"><?= $user["ROL"] === "ADMIN" ? "Administrador" : "Usuario" ?></span>
                    </div>

                    <div class="acciones">
                        <a href="dash_usuario.php?editar=1" class="btn btn-primary">Editar perfil</a>
                    </div>
                <?php else: ?>
                    <h2>Editar perfil</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <img src="<?= $fotoUrl ?>" alt="Foto" class="perfil-foto" onerror="this.src='Imagenes/logo.png'">

                        <label>Foto de perfil</label>
                        <input type="file" name="foto" accept="image/*">

                        <label>Nombre</label>
                        <input type="text" name="nombre" value="<?= htmlspecialchars($user["NOMBRE"]) ?>" required>

                        <label>Correo</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user["EMAIL"]) ?>" required>

                        <label>Dirección</label>
                        <input type="text" name="direccion" value="<?= htmlspecialchars($user["DIRECCION"] ?? "") ?>">

                        <label>Descripción</label>
                        <textarea name="descripcion" placeholder="Cuéntanos sobre ti..."><?= htmlspecialchars($user["DESCRIPCION"] ?? "") ?></textarea>

                        <div class="acciones">
                            <button type="submit" name="guardar_perfil" class="btn btn-primary">Guardar</button>
                            <a href="dash_usuario.php" class="btn btn-outline">Cancelar</a>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <!-- COLUMNA FAVORITOS -->
        <div>
            <div class="card">
                <h2>Mis favoritos</h2>
                <?php if (empty($favoritos)): ?>
                    <p class="vacio">Aún no tienes productos favoritos.</p>
                <?php else: ?>
                    <div class="fav-grid">
                        <?php foreach ($favoritos as $f):
                            $img = !empty($f["IMAGEN"]) ? "Imagenes/" . htmlspecialchars($f["IMAGEN"]) : "Imagenes/logo.png";
                        ?>
                        <div class="fav-card">
                            <img src="<?= $img ?>" alt="" onerror="this.src='Imagenes/logo.png'">
                            <div class="body">
                                <h4><?= htmlspecialchars($f["NOMBRE"]) ?></h4>
                                <div class="precio">$<?= number_format($f["PRECIO"], 0, ',', '.') ?></div>
                                <form method="POST">
                                    <input type="hidden" name="producto_id" value="<?= $f["ID"] ?>">
                                    <button type="submit" name="del_fav" class="btn btn-danger btn-sm">Quitar</button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2>Añadir a favoritos</h2>
                <p style="color:var(--muted);font-size:0.9rem;margin-bottom:16px;">Selecciona manillas o aretes para guardarlos en tu lista.</p>
                <div class="fav-grid">
                    <?php foreach ($productos as $p):
                        if (in_array($p["ID"], $favIds)) continue;
                        $img = !empty($p["IMAGEN"]) ? "Imagenes/" . htmlspecialchars($p["IMAGEN"]) : "Imagenes/logo.png";
                    ?>
                    <div class="fav-card">
                        <img src="<?= $img ?>" alt="" onerror="this.src='Imagenes/logo.png'">
                        <div class="body">
                            <h4><?= htmlspecialchars($p["NOMBRE"]) ?></h4>
                            <div class="precio">$<?= number_format($p["PRECIO"], 0, ',', '.') ?></div>
                            <form method="POST">
                                <input type="hidden" name="producto_id" value="<?= $p["ID"] ?>">
                                <button type="submit" name="add_fav" class="btn btn-primary btn-sm">Añadir</button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>