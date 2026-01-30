<?php
$nombre = '';
$correo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de contacto</title>
</head>
<body>

    <h1>Formulario de contacto</h1>

    <form method="POST" action="">
        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Correo electrónico:</label><br>
        <input type="email" name="correo"><br><br>

        <button type="submit">Enviar</button>
    </form>

    <hr>

    <?php if ($nombre && $correo): ?>
        <h2>Datos enviados:</h2>
        <p><strong>Nombre:</strong> <?php echo $nombre; ?></p>
        <p><strong>Correo:</strong> <?php echo $correo; ?></p>
    <?php endif; ?>

    <br>
    <a href="index.php">Volver al inicio</a>

</body>
</html>