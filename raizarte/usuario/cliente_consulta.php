<?php
session_start();
include("../conexion.php");

// Validar sesión de ADMIN
if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "ADMIN") {
    header("Location: ../inicio.php");
    exit();
}

// Mensajes
$mensaje = "";
if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "eliminado") $mensaje = "Usuario desactivado correctamente.";
    if ($_GET["msg"] == "activado")  $mensaje = "Usuario activado correctamente.";
}

// Consultas
$activos = $conn->query("SELECT * FROM usuarios WHERE ESTADO = 1 ORDER BY ID DESC");
$inactivos = $conn->query("SELECT * FROM usuarios WHERE ESTADO = 0 ORDER BY ID DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios - RAÍZ DE ARTE</title>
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
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 20px 60px;
            width: 100%;
        }

        .page-header {
            text-align: center;
            margin-bottom: 30px;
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

        .mensaje {
            text-align: center;
            padding: 12px 16px;
            background: #e8f5e9;
            color: #2e7d32;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.9rem;
        }

        .seccion-titulo {
            font-size: 1.5rem;
            color: var(--dark);
            margin: 30px 0 16px;
        }

        .tabla-wrap {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(92, 70, 51, 0.06);
            margin-bottom: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        th, td {
            padding: 14px 16px;
            text-align: left;
        }
        th {
            background: var(--dark);
            color: var(--white);
            font-weight: 500;
            letter-spacing: 0.5px;
            font-size: 0.82rem;
            text-transform: uppercase;
        }
        tr:nth-child(even) { background: var(--light); }
        tr:hover { background: var(--cream); }

        .btn {
            display: inline-block;
            padding: 7px 14px;
            border-radius: 30px;
            text-decoration: none;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            margin: 2px;
            transition: all 0.25s;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
        }
        .btn-editar {
            background: var(--primary);
            color: var(--white);
        }
        .btn-editar:hover { background: var(--secondary); }
        .btn-desactivar {
            background: #c0392b;
            color: var(--white);
        }
        .btn-desactivar:hover { background: #a93226; }
        .btn-activar {
            background: #27ae60;
            color: var(--white);
        }
        .btn-activar:hover { background: #1e8449; }
        .btn-detalle {
            background: var(--dark);
            color: var(--white);
        }
        .btn-detalle:hover { background: var(--primary); }

        .volver {
            text-align: center;
            margin-top: 30px;
        }
        .volver a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
        }
        .volver a:hover { text-decoration: underline; }

        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.6);
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
        }

        @media (max-width: 700px) {
            th, td { padding: 10px 12px; font-size: 0.82rem; }
            .btn { display: block; margin: 4px 0; text-align: center; }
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
        <a href="../cerrar_sesion.php">Cerrar Sesión</a>
    </div>
</nav>

<div class="main">
    <div class="page-header">
        <div class="subtitle">Administración</div>
        <h1>Gestión de Usuarios</h1>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <h2 class="seccion-titulo">Usuarios activos</h2>
    <div class="tabla-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
            <?php while ($row = $activos->fetch_assoc()): ?>
            <tr>
                <td><?= $row["ID"] ?></td>
                <td><?= htmlspecialchars($row["NOMBRE"]) ?></td>
                <td><?= htmlspecialchars($row["EMAIL"]) ?></td>
                <td>
                    <a href="usu_actualizar.php?id=<?= $row["ID"] ?>" class="btn btn-editar">Editar</a>
                    <a href="usu_eliminar.php?id=<?= $row["ID"] ?>" 
                       class="btn btn-desactivar"
                       onclick="return confirm('¿Desea desactivar este usuario?');">
                       Desactivar
                    </a>
                    <a href="usu_detalle.php?id=<?= $row["ID"] ?>" class="btn btn-detalle">Detalle</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <h2 class="seccion-titulo">Usuarios deshabilitados</h2>
    <div class="tabla-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
            <?php while ($row = $inactivos->fetch_assoc()): ?>
            <tr>
                <td><?= $row["ID"] ?></td>
                <td><?= htmlspecialchars($row["NOMBRE"]) ?></td>
                <td><?= htmlspecialchars($row["EMAIL"]) ?></td>
                <td>
                    <a href="usu_activar.php?id=<?= $row["ID"] ?>" 
                       class="btn btn-activar"
                       onclick="return confirm('¿Desea activar este usuario?');">
                       Activar
                    </a>
                    <a href="usu_detalle.php?id=<?= $row["ID"] ?>" class="btn btn-detalle">Detalle</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="volver">
        <a href="../dashboard_admin.php">← Volver al dashboard</a>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>