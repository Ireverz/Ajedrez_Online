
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
$usuario_id = (int)$_SESSION["id"];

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

$partida = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$partida) {
    die("La partida no existe.");
}

if (
    $usuario_id != $partida["jugador_blancas"] &&
    $usuario_id != $partida["jugador_negras"]
) {
    die("No tienes permiso para entrar.");
}

if ($partida["estado"] === "esperando") {
    die("Todavía falta que se una el segundo jugador.");
}

if ($partida["estado"] === "finalizada") {
    die("Esta partida ya terminó.");
}

$color = (
    $usuario_id == $partida["jugador_blancas"]
) ? "w" : "b";

if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Ajedrez Online - Tablero</title>

    <link rel="stylesheet" href="css/estilos.css">

    <style>
        body {
            display: block;
            padding: 20px;
        }

        .juego {
            max-width: 1000px;
            margin: auto;
        }

        .tablero {
            display: grid;
            grid-template-columns: repeat(8, 1fr);
            width: min(90vw, 560px);
            aspect-ratio: 1;
            margin: 20px auto;
            border: 5px solid #34495e;
        }

        .casilla {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            font-family: "Segoe UI Symbol",
                         "DejaVu Sans", serif;
            font-size: clamp(25px, 7vw, 55px);
            cursor: pointer;
            user-select: none;
        }

        .clara {
            background: #f0d9b5;
        }

        .oscura {
            background: #b58863;
        }

        .seleccionada {
            background: #facc15 !important;
        }

        .destino {
            box-shadow: inset 0 0 0 5px #22c55e;
        }

        .piezas-blancas {
            color: #fffdf4;
            text-shadow: 1px 2px 3px #222;
        }

        .piezas-negras {
            color: #171717;
            text-shadow: 1px 1px 2px white;
        }

        .informacion {
            background: #34495e;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            max-width: 600px;
            margin: auto;
        }

        .historial {
            background: #263746;
            padding: 15px;
            border-radius: 8px;
            max-height: 180px;
            overflow-y: auto;
            margin-top: 15px;
            text-align: left;
        }

        .estado-juego {
            color: #f1c40f;
            font-weight: bold;
            margin: 12px;
        }

        .acciones {
            display: flex;
            justify-content: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .acciones button {
            width: auto;
            padding: 12px 20px;
        }
    </style>

</head>

<body>

<div class="juego">

    <div class="informacion">

        <h1>♟ Ajedrez Online</h1>

        <p>
            Blancas:
            <strong>
                <?php echo htmlspecialchars($partida["nombre_blancas"]); ?>
            </strong>
        </p>

        <p>
            Negras:
            <strong>
                <?php echo htmlspecialchars($partida["nombre_negras"]); ?>
            </strong>
        </p>

        <p>
            Tú juegas con:
            <strong>
                <?php echo $color === "w" ? "BLANCAS ♔" : "NEGRAS ♚"; ?>
            </strong>
        </p>

        <p id="estado" class="estado-juego">
            Cargando partida...
        </p>

    </div>

    <div id="tablero" class="tablero"></div>

    <div class="informacion">

        <h3>Movimientos realizados</h3>

        <div id="historial" class="historial">
            Todavía no hay movimientos.
        </div>

        <div class="acciones">

            <button onclick="actualizarPartida()">
                Actualizar
            </button>

            <button onclick="location.href='panel.php'">
                Salir al panel
            </button>

        </div>

    </div>

</div>

<script>
const CODIGO = <?php echo json_encode($codigo); ?>;
const MI_COLOR = <?php echo json_encode($color); ?>;
const CSRF = <?php echo json_encode($_SESSION["csrf_token"]); ?>;
const FEN_INICIAL = <?php echo json_encode($partida["fen"]); ?>;
</script>

</body>
</html>
