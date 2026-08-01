<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAÍZ DE ARTE</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), 
                        url('imagenes/Imagen\ Index\ Arte.png') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            overflow: hidden;
        }

        .content {
            z-index: 2;
            max-width: 700px;
            padding: 0 20px;
        }

        .logo {
            width: 180px;
            margin-bottom: 30px;
            border-radius: 50%;
            border: 4px solid rgba(212, 175, 136, 0.8);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        h1 {
            font-size: 4.5rem;
            margin-bottom: 15px;
            text-shadow: 0 4px 15px rgba(0,0,0,0.7);
        }

        p {
            font-size: 1.5rem;
            margin-bottom: 50px;
            opacity: 0.95;
        }

        .btn-entrar {
            display: inline-block;
            background: #D4AF88;
            color: #5C4633;
            padding: 18px 60px;
            font-size: 1.4rem;
            font-weight: bold;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.4s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        .btn-entrar:hover {
            background: white;
            transform: scale(1.08);
            color: #5C4633;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .content {
            animation: fadeIn 1.5s ease;
        }
    </style>
</head>
<body>

    <div class="content">
        <img src="Imagenes/logo.png" alt="RAÍZ DE ARTE" class="logo">
        <h1>RAÍZ DE ARTE</h1>
        <p>Artesanía con alma y tradición</p>
        <a href="IndexProyecto.php" class="btn-entrar">ENTRAR AL SITIO</a>
    </div>

</body>
</html>