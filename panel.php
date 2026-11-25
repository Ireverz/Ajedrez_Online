
<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: iniciar_sesion.php");
    exit;
}

// Crear token de seguridad para los formularios
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$token = $_SESSION["csrf_token"];

?>


<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel - Ajedrez Online</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

<div class="contenedor">

    <h1>♟ Ajedrez Online</h1>

    <h2>
        ¡Bienvenido,
        <?php echo htmlspecialchars($_SESSION["nombre"]); ?>!
    </h2>

    <a href="php/historial.php">
        Consultar mi historial de partidas
    </a>

    <p>Selecciona cómo quieres jugar.</p>

    <hr>

    <h3>Crear una partida</h3>

    <form action="php/crear_partida.php" method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?php echo htmlspecialchars($token); ?>">

        <button type="submit">
            Crear nueva partida
        </button>

    </form>

    <hr>

    <h3>Unirse a una partida</h3>

    <form action="php/unirse_partida.php" method="POST">

        <input type="hidden"
               name="csrf_token"
               value="<?php echo htmlspecialchars($token); ?>">

        <input type="text"
               name="codigo"
               placeholder="Ingresa el código"
               maxlength="8"
               pattern="[A-Fa-f0-9]{8}"
               title="Ingresa un código de 8 caracteres"
               required>

        <button type="submit">
            Unirme a la partida
        </button>

    </form>

    <?php if (isset($_GET["error"])): ?>

        <p class="error">
            <?php echo htmlspecialchars($_GET["error"]); ?>
        </p>

    <?php endif; ?>

    <hr>

    <form action="php/cerrar_sesion.php" method="POST">
        <button type="submit">
            Cerrar sesión
        </button>
    </form>

</div>

</body>
</html>
