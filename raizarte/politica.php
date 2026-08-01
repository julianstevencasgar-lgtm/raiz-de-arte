<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Política de Protección de Datos - RAÍZ DE ARTE</title>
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
            line-height: 1.7;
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
            max-width: 800px;
            margin: 0 auto;
            padding: 50px 24px 70px;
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
            font-size: 2.4rem;
            color: var(--dark);
            margin-bottom: 10px;
        }
        .page-header p {
            color: var(--muted);
            font-size: 0.95rem;
        }

        .content {
            background: var(--white);
            border-radius: 12px;
            padding: 40px 36px;
            box-shadow: 0 4px 20px rgba(92, 70, 51, 0.06);
        }

        .content h2 {
            font-size: 1.45rem;
            color: var(--dark);
            margin: 28px 0 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid rgba(212, 175, 136, 0.35);
        }
        .content h2:first-child { margin-top: 0; }

        .content p {
            margin-bottom: 12px;
            font-size: 0.95rem;
            color: var(--text);
        }

        .content ul {
            margin: 10px 0 16px 22px;
            font-size: 0.95rem;
        }
        .content li { margin-bottom: 6px; }

        .content strong { color: var(--dark); }

        .fecha {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid #e8d9c8;
            font-size: 0.85rem;
            color: var(--muted);
            text-align: center;
        }

        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.6);
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
        }

        @media (max-width: 600px) {
            .content { padding: 28px 20px; }
            .page-header h1 { font-size: 1.9rem; }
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
        <a href="index.php">Inicio</a>
        <a href="catalogo.php">Catálogo</a>
        <?php if(isset($_SESSION["id"])): ?>
            <a href="cerrar_sesion.php">Cerrar Sesión</a>
        <?php else: ?>
            <a href="inicio.php">Iniciar Sesión</a>
        <?php endif; ?>
    </div>
</nav>

<div class="main">
    <div class="page-header">
        <div class="subtitle">Legal</div>
        <h1>Política de Protección de Datos</h1>
        <p>RAÍZ DE ARTE — Bogotá, Colombia</p>
    </div>

    <div class="content">
        <h2>1. Responsable del tratamiento</h2>
        <p>
            <strong>RAÍZ DE ARTE</strong> es el responsable del tratamiento de los datos personales 
            recolectados a través de este sitio web. Correo de contacto: 
            <strong>raizdearte4@gmail.com</strong>. Dirección: Calle 123 #45-67, Bogotá, Colombia.
        </p>

        <h2>2. Datos que recolectamos</h2>
        <p>Podemos recolectar la siguiente información cuando te registras o usas nuestros servicios:</p>
        <ul>
            <li>Nombre completo</li>
            <li>Correo electrónico</li>
            <li>Contraseña (almacenada de forma encriptada)</li>
            <li>Datos relacionados con pedidos o consultas que realices</li>
        </ul>

        <h2>3. Finalidad del tratamiento</h2>
        <p>Tus datos se utilizan para:</p>
        <ul>
            <li>Crear y administrar tu cuenta de usuario</li>
            <li>Procesar pedidos y gestionar envíos</li>
            <li>Enviarte información sobre productos, promociones o novedades (si lo autorizas)</li>
            <li>Cumplir obligaciones legales y mejorar nuestros servicios</li>
        </ul>

        <h2>4. Base legal</h2>
        <p>
            El tratamiento se realiza con base en tu consentimiento al registrarte y aceptar 
            esta política, así como en la ejecución de la relación comercial cuando realizas una compra, 
            de conformidad con la Ley 1581 de 2012 y el Decreto 1377 de 2013 de la República de Colombia.
        </p>

        <h2>5. Seguridad de los datos</h2>
        <p>
            Implementamos medidas técnicas y organizativas para proteger tus datos, incluyendo 
            el cifrado de contraseñas. Ningún sistema es 100% seguro, pero trabajamos para 
            minimizar riesgos de acceso no autorizado, pérdida o alteración de la información.
        </p>

        <h2>6. Conservación de los datos</h2>
        <p>
            Conservaremos tus datos mientras mantengas una cuenta activa o sea necesario 
            para cumplir las finalidades descritas, o por el tiempo que exija la ley. 
            Puedes solicitar la eliminación de tu cuenta en cualquier momento.
        </p>

        <h2>7. Tus derechos</h2>
        <p>Como titular de los datos, tienes derecho a:</p>
        <ul>
            <li>Conocer, actualizar y rectificar tus datos personales</li>
            <li>Solicitar prueba de la autorización otorgada</li>
            <li>Ser informado sobre el uso que se ha dado a tus datos</li>
            <li>Revocar la autorización y/o solicitar la eliminación de tus datos</li>
            <li>Presentar quejas ante la Superintendencia de Industria y Comercio</li>
        </ul>
        <p>
            Para ejercer estos derechos, escribe a <strong>raizdearte4@gmail.com</strong> 
            indicando tu nombre y el derecho que deseas ejercer.
        </p>

        <h2>8. Compartición de datos</h2>
        <p>
            No vendemos ni alquilamos tus datos personales. Solo los compartiremos con 
            terceros cuando sea necesario para prestar el servicio (por ejemplo, empresas 
            de mensajería) o cuando la ley lo exija.
        </p>

        <h2>9. Cookies</h2>
        <p>
            Este sitio puede utilizar cookies técnicas necesarias para el funcionamiento 
            de la sesión de usuario. No utilizamos cookies de publicidad de terceros 
            sin tu consentimiento.
        </p>

        <h2>10. Cambios a esta política</h2>
        <p>
            Podemos actualizar esta política en cualquier momento. La versión vigente 
            estará siempre disponible en esta página. Te recomendamos revisarla periódicamente.
        </p>

        <h2>11. Contacto</h2>
        <p>
            Si tienes dudas sobre esta política o sobre el tratamiento de tus datos, 
            contáctanos en: <strong>raizdearte4@gmail.com</strong>
        </p>

        <div class="fecha">
            Última actualización: julio de 2025
        </div>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>