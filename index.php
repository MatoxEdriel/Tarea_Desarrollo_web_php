<?php
$seccion = $_GET['seccion'] ?? 'Inicio';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página principal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        nav {
            text-align: center;
            margin-bottom: 20px;
        }

        nav a {
            text-decoration: none;
            color: #007bff;
            font-weight: bold;
            margin: 0 10px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .section-box {
            background-color: #eef2f7;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            margin: 20px 0;
        }

        .section-box p {
            font-size: 18px;
            font-weight: bold;
            color: #555;
        }

        .contact-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            background-color: #28a745;
            color: white;
            padding: 10px;
            border-radius: 5px;
            width: 250px;
            margin-left: auto;
            margin-right: auto;
        }

        .contact-link:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

    <div class="container">

        <h1>Página principal</h1>

        <nav>
            <a href="index.php?seccion=Inicio">Inicio</a>
            <a href="index.php?seccion=Unidades">Unidades</a>
            <a href="index.php?seccion=Contacto">Contacto</a>
        </nav>

        <div class="section-box">
            <h2>Sección seleccionada:</h2>
            <p><?php echo $seccion; ?></p>
        </div>

        <a class="contact-link" href="contacto.php">
            Ir al formulario de contacto
        </a>

    </div>

</body>
</html>