<?php
session_start();
include("conexion.php");

// Validar sesión de administrador (descomenta cuando lo necesites)
// if(!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "ADMIN") {
//     header("Location: inicio.php");
//     exit();
// }

$res_prod = $conn->query("SELECT COUNT(*) as total FROM productos");
$totalproductos = $res_prod->fetch_assoc()["total"];

$res_prov = $conn->query("SELECT COUNT(*) as total FROM proveedores");
$totalproveedores = $res_prov->fetch_assoc()["total"];

$res_usu = $conn->query("SELECT COUNT(*) as total FROM usuarios");
$totalusuarios = $res_usu->fetch_assoc()["total"];

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RAÍZ DE ARTE</title>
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
        .btn-nav {
            background: var(--dark);
            color: var(--white) !important;
            border-radius: 30px;
            padding: 9px 18px;
        }
        .btn-nav:hover { background: var(--primary); }

        .main {
            flex: 1;
            max-width: 1100px;
            margin: 0 auto;
            padding: 45px 20px 60px;
            width: 100%;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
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
            font-size: 2.5rem;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .page-header p {
            color: var(--muted);
            font-size: 1rem;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .card {
            background: var(--white);
            border-radius: 12px;
            padding: 36px 28px;
            box-shadow: 0 4px 20px rgba(92, 70, 51, 0.07);
            text-align: center;
            transition: all 0.35s ease;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 14px 32px rgba(92, 70, 51, 0.12);
        }

        .card .icon {
            width: 72px;
            height: 72px;
            margin: 0 auto 18px;
            border-radius: 50%;
            background: var(--cream);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .card .icon img {
            width: 48px;
            height: 48px;
            object-fit: cover;
        }

        .card h3 {
            font-size: 1.15rem;
            color: var(--muted);
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            margin-bottom: 8px;
        }
        .card .numero {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.2rem;
            color: var(--dark);
            font-weight: 600;
            margin-bottom: 6px;
            line-height: 1;
        }
        .card p {
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 22px;
        }

        .btn {
            display: inline-block;
            background: var(--dark);
            color: var(--white);
            padding: 11px 28px;
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 500;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s;
        }
        .btn:hover {
            background: var(--primary);
        }

        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.6);
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
        }

        @media (max-width: 600px) {
            .page-header h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

<div class="announcement">
    Panel de administración · <span>RAÍZ DE ARTE</span>
</div>

<nav>
    <a href="index.php" class="logo">RAÍZ <span>DE ARTE</span></a>
    <div>
        <a href="index.php">Inicio</a>
        <a href="catalogo.php">Catálogo</a>
        <a href="cerrar_sesion.php" class="btn-nav">Cerrar Sesión</a>
    </div>
</nav>

<div class="main">
    <div class="page-header">
        <div class="subtitle">Administración</div>
        <h1>Panel de control</h1>
        <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION["usuario"] ?? 'Administrador') ?></strong></p>
    </div>

    <div class="cards">
        <div class="card">
            <div class="icon">
                <img src="Imagenes/productos.png" alt="Productos" onerror="this.style.display='none'">
            </div>
            <h3>Productos</h3>
            <div class="numero"><?= $totalproductos ?></div>
            <p>Gestionar productos</p>
            <a href="usuario/productos_consulta.php" class="btn">Ver productos</a>
        </div>

        <div class="card">
            <div class="icon">
                <img src="Imagenes/proveedores.png" alt="Proveedores" onerror="this.style.display='none'">
            </div>
            <h3>Proveedores</h3>
            <div class="numero"><?= $totalproveedores ?></div>
            <p>Gestionar proveedores</p>
            <a href="usuario/proveedores_consulta.php" class="btn">Ver proveedores</a>
        </div>

        <div class="card">
            <div class="icon">
                <img src="Imagenes/usuarios.PNG" alt="Usuarios" onerror="this.style.display='none'">
            </div>
            <h3>Usuarios</h3>
            <div class="numero"><?= $totalusuarios ?></div>
            <p>Gestionar usuarios</p>
            <a href="usuario/cliente_consulta.php" class="btn">Ver usuarios</a>
        </div>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>