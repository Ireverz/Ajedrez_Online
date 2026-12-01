
<?php

session_start();

// ======================================
// COMPROBAR SESIÓN
// ======================================

if (!isset($_SESSION["id"])) {
    header("Location: iniciar_sesion.php");
    exit;
}

// ======================================
// CONEXIÓN A LA BASE DE DATOS
// ======================================

require_once "config/conexion.php";

// ======================================
// CREAR TOKEN DE SEGURIDAD
// ======================================

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$token = $_SESSION["csrf_token"];

// ======================================
// CONSULTAR MIS PARTIDAS
// ======================================

$idUsuario = (int)$_SESSION["id"];

$sqlPartidas = "SELECT
    p.id,
    p.codigo,
    p.estado,
    p.turno,
    p.fecha_inicio,
    blancas.nombre AS jugador_blancas,
    negras.nombre AS jugador_negras

FROM partidas p

INNER JOIN usuarios blancas
    ON p.jugador_blancas = blancas.id

LEFT JOIN usuarios negras
    ON p.jugador_negras = negras.id

WHERE
    (p.jugador_blancas = ? OR p.jugador_negras = ?)
    AND p.estado IN ('esperando', 'en_juego')

ORDER BY p.fecha_inicio DESC";

$stmtPartidas = $conexion->prepare($sqlPartidas);

if (!$stmtPartidas) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$stmtPartidas->bind_param(
    "ii",
    $idUsuario,
    $idUsuario
);

$stmtPartidas->execute();

$resultadoPartidas = $stmtPartidas->get_result();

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

    <hr>

    <!-- ==================================
         MIS PARTIDAS
    =================================== -->

    <h2>Mis partidas</h2>

    <?php if ($resultadoPartidas->num_rows > 0): ?>

        <table border="1" cellpadding="10" cellspacing="0">

            <thead>
                <tr>
                    <th>Código</th>
                    <th>Jugador blancas</th>
                    <th>Jugador negras</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>

            <?php while ($partida = $resultadoPartidas->fetch_assoc()): ?>

                <tr>

                    <td>
                        <?php echo htmlspecialchars($partida["codigo"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($partida["jugador_blancas"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars(
                            $partida["jugador_negras"] ?? "Esperando jugador"
                        ); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($partida["estado"]); ?>
                    </td>

                    <td>

                        <?php if ($partida["estado"] === "en_juego"): ?>

                            <a href="tablero.php?codigo=<?php echo urlencode($partida["codigo"]); ?>">
                                Continuar partida
                            </a>

                        <?php else: ?>

                            <a href="sala.php?codigo=<?php echo urlencode($partida["codigo"]); ?>">
                                Entrar a sala
                            </a>

                        <?php endif; ?>

                    </td>

                </tr>

            <?php endwhile; ?>

            </tbody>

        </table>

    <?php else: ?>

        <p>No tienes partidas pendientes.</p>

    <?php endif; ?>

    <hr>

    <!-- ==================================
         HISTORIAL
    =================================== -->

    <h3>Historial de partidas</h3>

    <a href="php/historial.php">
        Consultar mi historial de partidas
    </a>

    <hr>

    <!-- ==================================
         CREAR PARTIDA
    =================================== -->

    <h3>Crear una partida</h3>

    <form action="php/crear_partida.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($token); ?>"
        >

        <button type="submit">
            Crear nueva partida
        </button>

    </form>

    <hr>

    <!-- ==================================
         UNIRSE A PARTIDA
    =================================== -->

    <h3>Unirse a una partida</h3>

    <form action="php/unirse_partida.php" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo htmlspecialchars($token); ?>"
        >

        <input
            type="text"
            name="codigo"
            placeholder="Ingresa el código"
            maxlength="8"
            pattern="[A-Fa-f0-9]{8}"
            title="Ingresa un código de 8 caracteres"
            required
        >

        <button type="submit">
            Unirme a la partida
        </button>

    </form>

    <!-- ==================================
         MENSAJES DE ERROR
    =================================== -->

    <?php if (isset($_GET["error"])): ?>

        <p class="error">
            <?php echo htmlspecialchars($_GET["error"]); ?>
        </p>

    <?php endif; ?>

    <hr>

    <!-- ==================================
         CERRAR SESIÓN
    =================================== -->

    <form action="php/cerrar_sesion.php" method="POST">

        <button type="submit">
            Cerrar sesión
        </button>

    </form>

</div>

</body>
</html>
