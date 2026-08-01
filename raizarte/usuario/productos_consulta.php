<?php
session_start();
include("../conexion.php");

if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "ADMIN") {
    header("Location: ../inicio.php");
    exit();
}

$mensaje = "";
if (isset($_GET["msg"]) && $_GET["msg"] == "success") {
    $mensaje = "Producto guardado correctamente.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - RAÍZ DE ARTE</title>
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
            max-width: 1200px;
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

        .top-actions {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 22px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.25s;
        }
        .btn-nuevo {
            background: var(--dark);
            color: var(--white);
        }
        .btn-nuevo:hover { background: var(--primary); }
        .btn-editar {
            background: var(--primary);
            color: var(--white);
            padding: 7px 14px;
            font-size: 0.78rem;
        }
        .btn-editar:hover { background: var(--secondary); }

        .tabla-wrap {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(92, 70, 51, 0.06);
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

        .img-producto {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 8px;
            background: var(--cream);
        }
        .sin-img {
            font-size: 0.8rem;
            color: var(--muted);
        }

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
            .img-producto { width: 50px; height: 50px; }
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
        <a href="../catalogo.php">Catálogo</a>
        <a href="../dashboard_admin.php">Dashboard</a>
        <a href="../cerrar_sesion.php">Cerrar Sesión</a>
    </div>
</nav>

<div class="main">
    <div class="page-header">
        <div class="subtitle">Administración</div>
        <h1>Gestión de Productos</h1>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="mensaje"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <div class="top-actions">
        <a href="producto_from.php" class="btn btn-nuevo">+ Nuevo producto</a>
    </div>

    <div class="tabla-wrap">
        <table>
            <tr>
                <th>ID</th>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Proveedor</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
            <?php
            $sql = "SELECT p.*, pr.NOMBRE as proveedor_nombre 
                    FROM productos p 
                    LEFT JOIN proveedores pr ON p.PROVEEDOR_ID = pr.ID 
                    ORDER BY p.ID DESC";
            $resultado = $conn->query($sql);
            while ($row = $resultado->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row["ID"] ?></td>
                <td>
                    <?php if (!empty($row["IMAGEN"])): ?>
                        <img src="../Imagenes/<?= htmlspecialchars($row["IMAGEN"]) ?>" class="img-producto" alt="">
                    <?php else: ?>
                        <span class="sin-img">Sin imagen</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row["NOMBRE"]) ?></td>
                <td><?= htmlspecialchars($row["proveedor_nombre"] ?? 'Sin proveedor') ?></td>
                <td>$<?= number_format($row["PRECIO"] ?? 0, 0, ',', '.') ?></td>
                <td><?= $row["STOCK"] ?? 0 ?></td>
                <td>
                    <a href="producto_form.php?id=<?= $row["ID"] ?>" class="btn btn-editar">Editar</a>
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