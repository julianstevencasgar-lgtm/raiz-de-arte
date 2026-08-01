<?php
session_start();
include("conexion.php");
$mensaje = "";

if(isset($_POST["ingresar"]))
{
    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["email"]);
    $contraseña = $_POST["password"];

    if($nombre == "" || $correo == "" || $contraseña == "")
    {
        $mensaje = "Todos los campos son obligatorios";
    }
    else
    {
        $buscar = $conn->prepare("SELECT EMAIL FROM usuarios WHERE EMAIL = ?");
        $buscar->bind_param("s", $correo);
        $buscar->execute();
        $res = $buscar->get_result();

        if($res->num_rows > 0) {
            $mensaje = "El correo ya está registrado.";
            $buscar->close();
        } 
        else {
            $buscar->close();

            $contra_encriptada = password_hash($contraseña, PASSWORD_BCRYPT);
            $rol = "USER";
            $estado = 1;

            $stmt = $conn->prepare("INSERT INTO usuarios (NOMBRE, EMAIL, CONTRA_ENCRIPTADA, ROL, ESTADO) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssi", $nombre, $correo, $contra_encriptada, $rol, $estado);
            
            if($stmt->execute())
            {
                $_SESSION["id"] = $stmt->insert_id;
                $_SESSION["usuario"] = $nombre;
                $_SESSION["rol"] = $rol;

                header("Location: inicio.php");
                exit();
            }
            else
            {
                $mensaje = "Error al registrar el usuario.";
            }
            $stmt->close();
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - RAÍZ DE ARTE</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }

        .card {
            background: var(--white);
            max-width: 440px;
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(92, 70, 51, 0.1);
            overflow: hidden;
        }

        .card-header {
            background: var(--dark);
            color: var(--white);
            text-align: center;
            padding: 36px 24px 28px;
        }
        .card-header .subtitle {
            font-size: 0.75rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--primary);
            margin-bottom: 10px;
            font-weight: 500;
        }
        .card-header h1 {
            font-size: 2.2rem;
            margin-bottom: 6px;
        }
        .card-header p {
            font-size: 0.95rem;
            opacity: 0.85;
            font-weight: 300;
        }

        .card-body {
            padding: 36px 32px;
        }

        .mensaje {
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
            font-size: 0.8rem;
            font-weight: 500;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            color: var(--dark);
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 13px 15px;
            border: 1.5px solid #e0d0b8;
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: 'Montserrat', sans-serif;
            background: var(--light);
            margin-bottom: 18px;
            color: var(--text);
            transition: border-color 0.3s;
        }
        input:focus {
            outline: none;
            border-color: var(--primary);
        }

        .checkbox {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 8px 0 26px;
            font-size: 0.9rem;
            color: var(--muted);
        }
        .checkbox input { margin-top: 3px; }
        .checkbox a {
            color: var(--primary);
            text-decoration: none;
        }
        .checkbox a:hover { text-decoration: underline; }

        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: var(--dark);
            color: var(--white);
            border: none;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Montserrat', sans-serif;
        }
        .btn:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            font-size: 0.95rem;
            color: var(--muted);
        }
        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        .login-link a:hover { text-decoration: underline; }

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
    Envío gratis en compras mayores a <span>$80.000</span> · Aretes 2x1 todos los viernes
</div>

<nav>
    <a href="index.php" class="logo">RAÍZ <span>DE ARTE</span></a>
    <div>
        <a href="index.php">Inicio</a>
        <a href="inicio.php">Iniciar Sesión</a>
    </div>
</nav>

<div class="main">
    <div class="card">
        <div class="card-header">
            <div class="subtitle">Únete</div>
            <h1>Crear cuenta</h1>
            <p>Forma parte de nuestra comunidad artesanal</p>
        </div>

        <div class="card-body">
            <?php if(!empty($mensaje)): ?>
                <div class="mensaje"><?= $mensaje ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <label>Nombre completo</label>
                <input type="text" name="nombre" placeholder="Tu nombre" required>

                <label>Correo electrónico</label>
                <input type="email" name="email" placeholder="ejemplo@correo.com" required>

                <label>Contraseña</label>
                <input type="password" name="password" placeholder="Crea tu contraseña" required>

                <div class="checkbox">
                    <input type="checkbox" name="politica" value="1" required>
                    <span>Acepto la <a href="politica.php" target="_blank">Política de Protección de Datos</a></span>
                </div>

                <button type="submit" name="ingresar" class="btn">Registrarse</button>
            </form>

            <div class="login-link">
                ¿Ya tienes cuenta? <a href="inicio.php">Inicia sesión aquí</a>
            </div>
        </div>
    </div>
</div>

<footer>
    &copy; 2025 RAÍZ DE ARTE. Todos los derechos reservados.
</footer>

</body>
</html>