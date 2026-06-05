<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
</head>
<body>

<h2>Recupera tu contraseña</h2>
<p>Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.</p>

<form action="recuperar.php" method="POST">
    <label for="correo">Correo electrónico:</label>
    <input type="email" id="correo" name="correo" required>
    <button type="submit">Enviar enlace de recuperación</button>
</form>

</body>
</html>
