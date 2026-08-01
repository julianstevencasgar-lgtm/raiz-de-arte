<?php
session_start();
include("../conexion.php");

if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "ADMIN") {
    header("Location: ../inicio.php");
    exit();
}

$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

if ($id <= 0) {
    header("Location: cliente_consulta.php");
    exit();
}

$mensaje = "";
$tipo_mensaje = "";

// Procesar actualización
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["actualizar"])) {
    
    $nombre    = trim($_POST["nombre"]);
    $direccion = trim($_POST["direccion"]);
    $email     = trim($_POST["email"]);
    $rol       = $_POST["rol"];
    $estado    = intval($_POST["estado"]);

    if (empty($nombre) || empty($email)) {
        $mensaje = "Nombre y correo son obligatorios.";
        $tipo_mensaje = "error";
    } else {
        $stmt = $conn->prepare("UPDATE usuarios SET NOMBRE=?, DIRECCION=?, EMAIL=?, ROL=?, ESTADO=? WHERE ID=?");
        $stmt->bind_param("ssssii", $nombre, $direccion, $email, $rol, $estado, $id);

        if ($stmt->execute()) {
            $mensaje = "Usuario actualizado correctamente.";
            $tipo_mensaje = "success";
            header("refresh:2; url=cliente_consulta.php");
        } else {
            $mensaje = "Error al actualizar el usuario.";
            $tipo_mensaje = "error";
        }
        $stmt->close();
    }
}

// Cargar datos
$stmt = $conn->prepare("SELECT * FROM usuarios WHERE ID=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    $stmt->close();
    header("Location: cliente_consulta.php");
    exit();
}

$user = $resultado->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - RAÍZ DE ARTE</title>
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
            max-width: 560px;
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

        .mensaje {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.9rem;
        }
        .success { background: #e8f5e9; color: #2e7d32; }
        .error { background: #fdecea; color: #a94442; }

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

        input, select {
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
        <a href="cliente_consulta.php">Usuarios</a>
        <a href="../cerrar_sesion.php">Cerrar Sesión</a>
    </div>
</nav>

<div class="main">
    <div class="page-header">
        <div class="subtitle">Administración</div>
        <h1>Editar usuario</h1>
    </div>

    <div class="card">
        <?php if (!empty($mensaje)): ?>
            <div class="mensaje <?= $tipo_mensaje ?>">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="usu_actualizar.php?id=<?= $id ?>">
            <label>Nombre completo</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($user['NOMBRE']) ?>" required>

            <label>Dirección</label>
            <input type="text" name="direccion" value="<?= htmlspecialchars($user['DIRECCION'] ?? '') ?>">

            <label>Correo electrónico</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['EMAIL']) ?>" required>

            <label>Rol</label>
            <select name="rol" required>
                <option value="ADMIN" <?= $user['ROL'] === 'ADMIN' ? 'selected' : '' ?>>Administrador</option>
                <option value="USER" <?= $user['ROL'] === 'USER' ? 'selected' : '' ?>>Usuario</option>
            </select>

            <label>Estado</label>
            <select name="estado" required>
                <option value="1" <?= $user['ESTADO'] == 1 ? 'selected' : '' ?>>Activo</option>
                <option value="0" <?= $user['ESTADO'] == 0 ? 'selected' : '' ?>>Inactivo</option>
            </select>

            <div class="acciones">
                <button type="submit" name="actualizar" class="btn btn-guardar">Guardar cambios</button>
                <a href="cliente_consulta.php" class="btn btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>