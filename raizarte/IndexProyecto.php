<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAÍZ DE ARTE - Artesanía con el Alma</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--light);
            color: var(--text);
            line-height: 1.6;
            font-weight: 400;
        }

        h1, h2, h3, h4 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
        }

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
        .announcement span {
            color: var(--primary);
        }

        nav {
            background: var(--white);
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 20px rgba(92, 70, 51, 0.08);
            border-bottom: 1px solid rgba(212, 175, 136, 0.25);
        }

        .logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--dark);
            text-decoration: none;
            letter-spacing: 2px;
        }
        .logo span {
            color: var(--primary);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .nav-links a {
            color: var(--dark);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            padding: 8px 14px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 14px;
            right: 14px;
            height: 1.5px;
            background: var(--primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .nav-links a:hover::after {
            transform: scaleX(1);
        }

        .btn-nav {
            background: var(--dark) !important;
            color: var(--white) !important;
            border-radius: 30px;
            padding: 10px 22px !important;
        }
        .btn-nav:hover {
            background: var(--primary) !important;
            color: var(--white) !important;
        }
        .btn-nav::after {
            display: none !important;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 1.6rem;
            color: var(--dark);
            cursor: pointer;
        }

        .hero {
            height: 68vh;
            min-height: 420px;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translate(-50%, -50%);
            object-fit: cover;
            z-index: 0;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(61, 46, 34, 0.72) 0%,
                rgba(92, 70, 51, 0.55) 50%,
                rgba(61, 46, 34, 0.78) 100%
            );
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: var(--white);
            max-width: 800px;
            padding: 0 24px;
        }

        .hero-badge {
            display: inline-block;
            border: 1px solid rgba(255,255,255,0.4);
            padding: 6px 18px;
            font-size: 0.75rem;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-bottom: 28px;
            font-weight: 500;
        }

        .hero-content h1 {
            font-size: clamp(2.8rem, 7vw, 5rem);
            line-height: 1.1;
            margin-bottom: 18px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .hero-content p {
            font-size: 1.15rem;
            font-weight: 300;
            margin-bottom: 40px;
            opacity: 0.92;
            max-width: 520px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-btns {
            display: flex;
            gap: 16px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 15px 36px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            text-decoration: none;
            transition: all 0.35s ease;
            cursor: pointer;
        }

        .btn-primary {
            background: var(--white);
            color: var(--dark);
        }
        .btn-primary:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .btn-outline {
            background: transparent;
            color: var(--white);
            border: 1.5px solid rgba(255,255,255,0.7);
        }
        .btn-outline:hover {
            background: var(--white);
            color: var(--dark);
            border-color: var(--white);
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-header .subtitle {
            font-size: 0.8rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 12px;
        }

        .section-header h2 {
            font-size: clamp(2.2rem, 4vw, 3.2rem);
            color: var(--dark);
            margin-bottom: 14px;
        }

        .section-header p {
            max-width: 560px;
            margin: 0 auto;
            color: var(--muted);
            font-size: 1rem;
        }

        .productos {
            padding: 80px 5%;
            background: var(--light);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 28px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .product-card {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(92, 70, 51, 0.06);
            transition: all 0.4s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 18px 40px rgba(92, 70, 51, 0.12);
        }

        .product-img {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1 / 1.1;
            background: var(--cream);
        }

        .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .product-card:hover .product-img img {
            transform: scale(1.06);
        }

        .product-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: var(--dark);
            color: var(--white);
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: 500;
        }

        .product-body {
            padding: 22px 20px 26px;
            text-align: center;
        }

        .product-body h3 {
            font-size: 1.35rem;
            color: var(--dark);
            margin-bottom: 6px;
            font-weight: 600;
        }

        .product-body .price {
            font-size: 1.05rem;
            color: var(--secondary);
            font-weight: 500;
            margin-bottom: 16px;
        }

        .product-body .btn-sm {
            display: inline-block;
            font-size: 0.78rem;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: var(--dark);
            text-decoration: none;
            border-bottom: 1.5px solid var(--primary);
            padding-bottom: 2px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .product-body .btn-sm:hover {
            color: var(--primary);
            border-color: var(--dark);
        }

        .historia {
            padding: 100px 5%;
            background: var(--cream);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
            max-width: 1300px;
            margin: 0 auto;
        }

        .historia-text .subtitle {
            font-size: 0.8rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 14px;
        }

        .historia-text h2 {
            font-size: clamp(2.2rem, 4vw, 3rem);
            color: var(--dark);
            margin-bottom: 22px;
            line-height: 1.2;
        }

        .historia-text p {
            color: var(--muted);
            font-size: 1.05rem;
            margin-bottom: 18px;
            line-height: 1.8;
        }

        .historia-visual {
            position: relative;
            height: 560px;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .historia-visual::before {
            content: none !important;
            display: none !important;
}

        .historia-visual img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
}

        .promos {
            padding: 80px 5%;
            background: var(--darker);
            color: var(--white);
            text-align: center;
        }

        .promos .section-header h2 {
            color: var(--white);
        }

        .promos .section-header .subtitle {
            color: var(--primary);
        }

        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            max-width: 1000px;
            margin: 40px auto 0;
        }

        .promo-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(212, 175, 136, 0.25);
            border-radius: 12px;
            padding: 36px 28px;
            transition: all 0.3s ease;
        }

        .promo-card:hover {
            background: rgba(255,255,255,0.1);
            border-color: var(--primary);
            transform: translateY(-5px);
        }

        .promo-card .icon {
            font-size: 2rem;
            margin-bottom: 16px;
        }

        .promo-card h3 {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: var(--primary);
        }

        .promo-card p {
            font-size: 0.95rem;
            opacity: 0.85;
            line-height: 1.6;
        }

        .cta-final {
            padding: 90px 5%;
            background: var(--white);
            text-align: center;
        }

        .cta-final h2 {
            font-size: clamp(2rem, 4vw, 2.8rem);
            color: var(--dark);
            margin-bottom: 18px;
        }

        .cta-final p {
            color: var(--muted);
            margin-bottom: 32px;
            font-size: 1.05rem;
        }

        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.75);
            padding: 60px 5% 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto 50px;
        }

        .footer-brand .logo {
            color: var(--white);
            font-size: 1.6rem;
            margin-bottom: 16px;
            display: block;
        }

        .footer-brand p {
            font-size: 0.9rem;
            line-height: 1.7;
            max-width: 280px;
        }

        .footer-col h4 {
            color: var(--white);
            font-size: 1.1rem;
            margin-bottom: 18px;
            letter-spacing: 1px;
        }

        .footer-col a,
        .footer-col p {
            display: block;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 10px;
            transition: color 0.3s;
        }

        .footer-col a:hover {
            color: var(--primary);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 24px;
            text-align: center;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
        }

        @media (max-width: 900px) {
            .historia {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .historia-visual {
                height: 300px;
                order: -1;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            .menu-toggle {
                display: block;
            }
            .nav-links.active {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: var(--white);
                padding: 20px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                gap: 4px;
            }
            .hero {
                height: 80vh;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 30px;
            }
        }
    </style>
</head>
<body>

<div class="announcement">
    Envío gratis en compras mayores a <span>$80.000</span> &nbsp;·&nbsp; Aretes 2x1 todos los viernes
</div>

<nav>
    <a href="IndexProyecto.php" class="logo">RAÍZ <span>DE ARTE</span></a>
    
    <button class="menu-toggle" onclick="document.querySelector('.nav-links').classList.toggle('active')" aria-label="Menú">☰</button>
    
    <div class="nav-links">
        <a href="#productos">Productos</a>
        <a href="#historia">Historia</a>
        <a href="#promos">Promociones</a>
        <?php if(isset($_SESSION["id"])): ?>
            <a href="cerrar_sesion.php" class="btn-nav">Cerrar Sesión</a>
        <?php else: ?>
            <a href="inicio.php" class="btn-nav">Iniciar Sesión</a>
        <?php endif; ?>
    </div>
</nav>

<section class="hero">
    <video autoplay muted loop playsinline>
        <source src="Imagenes/promo.mp4" type="video/mp4">
    </video>

    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="hero-badge">Artesanía Colombiana</div>
        <h1>Artesanía con el Alma</h1>
        <p>Manillas y aretes hechos a mano con tradición, energía positiva y el amor de nuestras raíces.</p>
        <div class="hero-btns">
            <a href="catalogo.php" class="btn btn-primary">Explorar Colección</a>
            <a href="#historia" class="btn btn-outline">Nuestra Historia</a>
        </div>
    </div>
</section>

<section class="productos" id="productos">
    <div class="section-header">
        <div class="subtitle">Selección especial</div>
        <h2>Productos Destacados</h2>
        <p>Piezas únicas elaboradas a mano con materiales naturales y técnicas ancestrales.</p>
    </div>

    <div class="product-grid">
        <div class="product-card">
            <div class="product-img">
                <span class="product-badge">Destacado</span>
                <img src="Imagenes/Manilla Cruz.jpg" alt="Aretes Luz de Sol" onerror="this.src='Imagenes/logo.png'">
            </div>
            <div class="product-body">
                <h3>Aretes Luz de Sol</h3>
                <p class="price">$25.000</p>
                <a href="catalogo.php" class="btn-sm">Ver producto</a>
            </div>
        </div>

        <div class="product-card">
            <div class="product-img">
                <img src="Imagenes/Aretes Artesanales.png" alt="Manilla Yin Yang" onerror="this.src='Imagenes/logo.png'">
            </div>
            <div class="product-body">
                <h3>Manilla Yin Yang</h3>
                <p class="price">$28.000</p>
                <a href="catalogo.php" class="btn-sm">Ver producto</a>
            </div>
        </div>

        <div class="product-card">
            <div class="product-img">
                <span class="product-badge">Nuevo</span>
                <img src="Imagenes/Manilla Ying Yang.avif" alt="Aretes Amuleto Floral" onerror="this.src='Imagenes/logo.png'">
            </div>
            <div class="product-body">
                <h3>Aretes Amuleto Floral</h3>
                <p class="price">$22.000</p>
                <a href="catalogo.php" class="btn-sm">Ver producto</a>
            </div>
        </div>
    </div>
</section>

<section class="historia" id="historia">
    <div class="historia-text">
        <div class="subtitle">Quiénes somos</div>
        <h2>Nuestra Historia</h2>
        <p>
            Raíz de Arte nace con el propósito de preservar las técnicas artesanales colombianas 
            y conectar a las personas con la energía de la naturaleza a través de piezas únicas.
        </p>
        <p>
            Cada manilla y arete es elaborado a mano, cargado de tradición, simbolismo y 
            el alma de quienes los crean. Creemos en la belleza que nace de lo auténtico.
        </p>
        <a href="catalogo.php" class="btn btn-primary" style="margin-top:10px;">Conoce nuestras piezas</a>
    </div>
    <div class="historia-visual">
    <img src="Imagenes/historia 2.jpg" alt="Raíz de Arte">
</div>
</section>

<section class="promos" id="promos">
    <div class="section-header">
        <div class="subtitle">Beneficios</div>
        <h2>Promociones Especiales</h2>
    </div>
    <div class="promo-grid">
        <div class="promo-card">
            <div class="icon">🎁</div>
            <h3>10% de descuento</h3>
            <p>Compra 5 manillas o aretes y recibe un 10% de descuento en tu pedido.</p>
        </div>
        <div class="promo-card">
            <div class="icon">✨</div>
            <h3>2x1 en Aretes</h3>
            <p>Aretes artesanales: lleva 2 y paga 1 todos los viernes.</p>
        </div>
        <div class="promo-card">
            <div class="icon">🌿</div>
            <h3>Accesorio sorpresa</h3>
            <p>En compras mayores a $80.000 te llevas un accesorio sorpresa de regalo.</p>
        </div>
    </div>
</section>

<section class="cta-final">
    <h2>¿Lista para encontrar tu pieza?</h2>
    <p>Explora nuestra colección completa de manillas y aretes hechos con el alma.</p>
    <a href="catalogo.php" class="btn btn-primary">Ir al Catálogo</a>
</section>

<footer>
    <div class="footer-grid">
        <div class="footer-brand">
            <a href="index.php" class="logo">RAÍZ <span style="color:var(--primary)">DE ARTE</span></a>
            <p>Artesanía colombiana hecha a mano. Piezas únicas con tradición, energía y alma.</p>
        </div>
        <div class="footer-col">
            <h4>Navegación</h4>
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="#historia">Historia</a>
            <a href="#promos">Promociones</a>
        </div>
        <div class="footer-col">
            <h4>Cuenta</h4>
            <?php if(isset($_SESSION["id"])): ?>
                <a href="cerrar_sesion.php">Cerrar Sesión</a>
            <?php else: ?>
                <a href="inicio.php">Iniciar Sesión</a>
            <?php endif; ?>
            <a href="catalogo.php">Mis pedidos</a>
        </div>
        <div class="footer-col">
            <h4>Contacto</h4>
            <p>Calle 123 #45-67, Bogotá</p>
            <p>raizdearte4@gmail.com</p>
            <p>Facebook · Instagram</p>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
    </div>
</footer>

</body>
</html>