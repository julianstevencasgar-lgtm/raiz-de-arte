<?php
session_start();

$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["enviar"])) {
    $nombre   = trim($_POST["nombre"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $tipoPieza = trim($_POST["tipo"] ?? "");
    $idea     = trim($_POST["idea"] ?? "");

    if ($nombre === "" || $telefono === "" || $email === "" || $tipoPieza === "" || $idea === "") {
        $mensaje = "Por favor completa todos los campos.";
        $tipo = "error";
    } else {
        // Aquí podrías guardar en BD o enviar correo
        // Por ahora solo confirmamos
        $mensaje = "¡Solicitud enviada! Te contactaremos pronto.";
        $tipo = "success";
        $nombre = $telefono = $email = $tipoPieza = $idea = "";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personalizar - RAÍZ DE ARTE</title>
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
            max-width: 1100px;
            margin: 0 auto;
            padding: 50px 24px 70px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        .info .subtitle {
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 12px;
        }
        .info h1 {
            font-size: 2.6rem;
            color: var(--dark);
            margin-bottom: 20px;
            line-height: 1.15;
        }
        .info p {
            color: var(--muted);
            font-size: 1rem;
            margin-bottom: 16px;
            line-height: 1.75;
        }
        .info ul {
            list-style: none;
            margin-top: 24px;
        }
        .info ul li {
            color: var(--muted);
            font-size: 0.95rem;
            margin-bottom: 12px;
            padding-left: 4px;
        }
        .info ul li::before {
            content: "✦ ";
            color: var(--primary);
        }

        .card {
            background: var(--white);
            border-radius: 16px;
            padding: 36px 32px;
            box-shadow: 0 8px 30px rgba(92, 70, 51, 0.08);
        }
        .card h2 {
            text-align: center;
            font-size: 1.6rem;
            color: var(--dark);
            margin-bottom: 6px;
        }
        .card .card-sub {
            text-align: center;
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 28px;
        }

        .mensaje {
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 18px;
            text-align: center;
            font-size: 0.9rem;
        }
        .success { background: #e8f5e9; color: #2e7d32; }
        .error { background: #fdecea; color: #a94442; }

        .row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            margin-top: 14px;
            font-size: 0.75rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--dark);
        }
        .row-2 label { margin-top: 0; }

        input, select, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #e8d9c8;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: 'Montserrat', sans-serif;
            background: var(--light);
            color: var(--text);
            transition: border-color 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-enviar {
            width: 100%;
            margin-top: 22px;
            padding: 14px;
            border: none;
            border-radius: 50px;
            background: var(--dark);
            color: var(--white);
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: background 0.3s;
        }
        .btn-enviar:hover { background: var(--primary); }

        footer {
            background: var(--darker);
            color: rgba(255,255,255,0.6);
            text-align: center;
            padding: 20px;
            font-size: 0.85rem;
        }

        @media (max-width: 800px) {
            .main {
                grid-template-columns: 1fr;
                gap: 36px;
            }
            .info h1 { font-size: 2.1rem; }
            .row-2 { grid-template-columns: 1fr; }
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
        <?php if (isset($_SESSION["id"])): ?>
            <a href="cerrar_sesion.php">Cerrar Sesión</a>
        <?php else: ?>
            <a href="inicio.php">Iniciar Sesión</a>
        <?php endif; ?>
    </div>
</nav>

<div class="main">
    <div class="info">
        <div class="subtitle">Hecho a tu medida</div>
        <h1>Piezas Personalizadas</h1>
        <p>
            ¿Tienes una idea especial en mente? Creamos manillas y
            aretes únicos según tus preferencias, colores, símbolos y
            energía que quieras transmitir.
        </p>
        <p>
            Cada pieza personalizada se elabora a mano con los mismos
            materiales naturales y técnicas artesanales que caracterizan a
            Raíz de Arte.
        </p>
        <ul>
            <li>Elige colores, materiales y símbolos</li>
            <li>Incluye iniciales, fechas o mensajes</li>
            <li>Diseños para regalo o uso personal</li>
            <li>Tiempo de elaboración: 5 a 10 días hábiles</li>
        </ul>
    </div>

    <div class="card">
        <h2>Solicita tu pieza</h2>
        <p class="card-sub">Cuéntanos tu idea y te contactamos</p>

        <?php if (!empty($mensaje)): ?>
            <div class="mensaje <?= $tipo ?>"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row-2">
                <div>
                    <label>Nombre</label>
                    <input type="text" name="nombre" placeholder="Tu nombre" value="<?= htmlspecialchars($nombre ?? '') ?>" required>
                </div>
                <div>
                    <label>Teléfono / WhatsApp</label>
                    <input type="tel" name="telefono" placeholder="300 000 0000" value="<?= htmlspecialchars($telefono ?? '') ?>" required>
                </div>
            </div>

            <label>Correo electrónico</label>
            <input type="email" name="email" placeholder="correo@ejemplo.com" value="<?= htmlspecialchars($email ?? '') ?>" required>

            <label>Tipo de pieza</label>
            <select name="tipo" required>
                <option value="">Selecciona una opción</option>
                <option value="Manilla" <?= (($tipoPieza ?? '') === 'Manilla') ? 'selected' : '' ?>>Manilla</option>
                <option value="Aretes" <?= (($tipoPieza ?? '') === 'Aretes') ? 'selected' : '' ?>>Aretes</option>
                <option value="Ambos" <?= (($tipoPieza ?? '') === 'Ambos') ? 'selected' : '' ?>>Ambos</option>
                <option value="Otro" <?= (($tipoPieza ?? '') === 'Otro') ? 'selected' : '' ?>>Otro</option>
            </select>

            <label>Describe tu idea</label>
            <textarea name="idea" placeholder="Colores, símbolos, materiales, mensaje especial, ocasión..." required><?= htmlspecialchars($idea ?? '') ?></textarea>

            <button type="submit" name="enviar" class="btn-enviar">Enviar solicitud</button>
        </form>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>