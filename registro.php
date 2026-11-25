
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Ajedrez Online</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="contenedor">

    <h1>♟ Ajedrez Online</h1>
    <h2>Crear una cuenta</h2>

    <form action="php/procesar_registro.php"
          method="POST">

        <label>Nombre completo</label>
        <input type="text"
               name="nombre"
               placeholder="Escribe tu nombre"
               maxlength="100"
               required>

        <label>Correo electrónico</label>
        <input type="email"
               name="correo"
               placeholder="ejemplo@gmail.com"
               maxlength="150"
               required>

        <label>Contraseña</label>
        <input type="password"
               name="password"
               placeholder="Mínimo 8 caracteres"
               minlength="8"
               required>

        <button type="submit">
            Registrarme
        </button>

    </form>

    <p>¿Ya tienes una cuenta?</p>

    <a href="iniciar_sesion.php">
        Iniciar sesión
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
