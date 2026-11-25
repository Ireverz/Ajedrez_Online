
<?php

session_start();

require_once "config/conexion.php";

if (!isset($_SESSION["id"])) {
    header("Location: iniciar_sesion.php");
    exit;
}

if (!isset($_GET["codigo"])) {
    header("Location: panel.php");
    exit;
}

$codigo = strtoupper(trim($_GET["codigo"]));
$usuario_id = (int) $_SESSION["id"];

$sql = "SELECT
            p.*,
            blancas.nombre AS nombre_blancas,
            negras.nombre AS nombre_negras
        FROM partidas p
        INNER JOIN usuarios blancas
            ON p.jugador_blancas = blancas.id
        LEFT JOIN usuarios negras
            ON p.jugador_negras = negras.id
        WHERE p.codigo = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();

$resultado = $stmt->get_result();
$partida = $resultado->fetch_assoc();

$stmt->close();

if (!$partida) {
    die("La partida no existe.");
}

// Verificar que el usuario pertenezca a la partida
if (
    $usuario_id != $partida["jugador_blancas"] &&
    $usuario_id != $partida["jugador_negras"]
) {
    die("No tienes permiso para entrar a esta partida.");
}

$es_blancas =
    $usuario_id == $partida["jugador_blancas"];

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sala de partida</title>

    <link rel="stylesheet" href="css/estilos.css">

    <?php if ($partida["estado"] === "esperando"): ?>
        <meta http-equiv="refresh" content="3">
    <?php endif; ?>

</head>

<body>

<div class="contenedor">

    <h1>♟ Ajedrez Online</h1>

    <h2>Sala de partida</h2>

    <p>Tu código de partida es:</p>

    <h1>
        <?php echo htmlspecialchars($partida["codigo"]); ?>
    </h1>

    <p>Comparte este código con tu contrincante.</p>

    <hr>

    <h3>Jugadores</h3>

    <p>
        ♔ Blancas:
        <?php echo htmlspecialchars($partida["nombre_blancas"]); ?>
    </p>

    <p>
        ♚ Negras:

        <?php
        echo $partida["nombre_negras"]
            ? htmlspecialchars($partida["nombre_negras"])
            : "Esperando jugador...";
        ?>
    </p>

    <hr>

    <?php if ($partida["estado"] === "esperando"): ?>

        <h3>Esperando al segundo jugador...</h3>

        <p>Esta pantalla se actualizará automáticamente.</p>

        <p>Cuando se una el segundo jugador comenzará la partida.</p>

        
    <?php elseif ($partida["estado"] === "en_juego"): ?>

        <h3>¡Los dos jugadores están listos!</h3>

        <p>¡Los dos jugadores están listos!</p>

        <p>Tu color es:
            <strong>
             <?php echo $es_blancas ? "BLANCAS" : "NEGRAS"; ?>
            </strong>
        </p>

        <a href="tablero.php?codigo=<?php echo urlencode($codigo); ?>">
            <button type="button">
                Entrar al tablero
            </button>
        </a>

    <?php else: ?>
 
        <h3>Esta partida ha finalizado.</h3>

    <?php endif; ?>

    <a href="panel.php">Regresar al panel</a>

</div>

</body>
</html>
