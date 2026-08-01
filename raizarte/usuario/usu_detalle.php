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

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE ID = ?");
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
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de Usuario - RAÍZ DE ARTE</title>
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

        h1, h2 { font-family: 'Cormorant Garamond', serif; font-weight: 600; }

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
            max-width: 600px;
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

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
            border-bottom: 1px solid #f0e8dc;
            gap: 16px;
        }
        .info-row:last-child { border-bottom: none; }

        .label {
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--muted);
        }
        .value {
            font-size: 1rem;
            color: var(--dark);
            font-weight: 500;
            text-align: right;
        }

        .estado {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 30px;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .activo {
            background: #e8f5e9;
            color: #2e7d32;
        }
        .inactivo {
            background: #fdecea;
            color: #c0392b;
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
        .btn-editar {
            background: var(--dark);
            color: var(--white);
        }
        .btn-editar:hover { background: var(--primary); }
        .btn-volver {
            background: transparent;
            color: var(--dark);
            border: 1.5px solid #e0d0b8;
        }
        .btn-volver:hover {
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
        <h1>Detalle del usuario</h1>
    </div>

    <div class="card">
        <div class="info-row">
            <span class="label">ID</span>
            <span class="value"><?= $user["ID"] ?></span>
        </div>
        <div class="info-row">
            <span class="label">Nombre completo</span>
            <span class="value"><?= htmlspecialchars($user["NOMBRE"]) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Dirección</span>
            <span class="value"><?= htmlspecialchars($user["DIRECCION"] ?? 'No registrada') ?></span>
        </div>
        <div class="info-row">
            <span class="label">Correo electrónico</span>
            <span class="value"><?= htmlspecialchars($user["EMAIL"]) ?></span>
        </div>
        <div class="info-row">
            <span class="label">Rol</span>
            <span class="value"><?= $user["ROL"] === "ADMIN" ? "Administrador" : "Usuario" ?></span>
        </div>
        <div class="info-row">
            <span class="label">Estado</span>
            <span>
                <?php if ($user["ESTADO"] == 1): ?>
                    <span class="estado activo">Activo</span>
                <?php else: ?>
                    <span class="estado inactivo">Inactivo</span>
                <?php endif; ?>
            </span>
        </div>

        <div class="acciones">
            <a href="usu_actualizar.php?id=<?= $user["ID"] ?>" class="btn btn-editar">Editar</a>
            <a href="cliente_consulta.php" class="btn btn-volver">Volver al listado</a>
        </div>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>