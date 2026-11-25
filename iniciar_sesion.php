
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - Ajedrez Online</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="contenedor">

    <h1>♟ Ajedrez Online</h1>
    <h2>Iniciar sesión</h2>

    <?php if (isset($_GET['registro'])): ?>
        <p style="color:lightgreen">
            ¡Registro exitoso! Ahora inicia sesión.
        </p>
    <?php endif; ?>

    <form action="php/procesar_login.php"
          method="POST">

        <label>Correo electrónico</label>

        <input type="email"
               name="correo"
               placeholder="Tu correo"
               required>

        <label>Contraseña</label>

        <input type="password"
               name="password"
               placeholder="Tu contraseña"
               required>

        <button type="submit">
            Entrar
        </button>

    </form>

    <p>¿No tienes cuenta?</p>

    <a href="registro.php">
        Registrarme
    </a>

    <p class="error">
        <?php
        if (isset($_GET['error'])) {
            echo htmlspecialchars($_GET['error']);
        }
        ?>
    </p>

</div>

</body>
</html>
