
<?php

session_start();

require_once "../config/conexion.php";

header("Content-Type: application/json; charset=utf-8");

function responder($codigo, $datos) {
    http_response_code($codigo);
    echo json_encode($datos);
    exit;
}

if (!isset($_SESSION["id"])) {
    responder(401, ["ok" => false, "error" => "Sesión no válida."]);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(405, ["ok" => false, "error" => "Método no permitido."]);
}

$datos = json_decode(file_get_contents("php://input"), true);

if (!is_array($datos)) {
    responder(400, ["ok" => false, "error" => "Datos incorrectos."]);
}

if (
    !isset($datos["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"] ?? "", $datos["csrf_token"])
) {
    responder(403, ["ok" => false, "error" => "Token de seguridad incorrecto."]);
}

$usuario = (int) $_SESSION["id"];

$codigo = strtoupper(trim($datos["codigo"] ?? ""));
$fenAnterior = $datos["fen_anterior"] ?? "";
$fenNuevo = $datos["fen_nuevo"] ?? "";

$origen = $datos["origen"] ?? "";
$destino = $datos["destino"] ?? "";
$pieza = $datos["pieza"] ?? "";
$notacion = $datos["notacion"] ?? "";
$promocion = $datos["promocion"] ?? "";

if (
    !preg_match('/^[A-F0-9]{8}$/', $codigo) ||
    !preg_match('/^[a-h][1-8]$/', $origen) ||
    !preg_match('/^[a-h][1-8]$/', $destino) ||
    !in_array($pieza, ["p","n","b","r","q","k"], true) ||
    !in_array($promocion, ["","q","r","b","n"], true) ||
    !is_string($fenAnterior) ||
    !is_string($fenNuevo) ||
    !is_string($notacion) ||
    strlen($fenAnterior) > 100 ||
    strlen($fenNuevo) > 100 ||
    strlen($notacion) > 20
) {
    responder(400, ["ok" => false, "error" => "Movimiento incorrecto."]);
}

try {

    $conexion->begin_transaction();

    // Bloquear la partida para evitar dos movimientos simultáneos
    $sql = "SELECT * FROM partidas
            WHERE codigo = ?
            FOR UPDATE";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    $partida = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$partida) {
        throw new Exception("Partida no encontrada.");
    }

    if ($partida["estado"] !== "en_juego") {
        throw new Exception("La partida no está activa.");
    }

    // Comprobar que el jugador pertenezca a la partida
    if (
        $usuario != $partida["jugador_blancas"] &&
        $usuario != $partida["jugador_negras"]
    ) {
        throw new Exception("No perteneces a esta partida.");
    }

    // Comprobar que el FEN no haya cambiado
    if (!hash_equals($partida["fen"], $fenAnterior)) {
        throw new Exception("El tablero está desactualizado. Actualiza la partida.");
    }

    // Comprobar a quién corresponde mover
    $turnoActual = substr($partida["fen"], 0, 0);

    // El turno está en la segunda sección del FEN
    $secciones = explode(" ", $partida["fen"]);
    $turnoFEN = $secciones[1] ?? "";

    $colorJugador = (
        $usuario == $partida["jugador_blancas"]
    ) ? "w" : "b";

    if ($turnoFEN !== $colorJugador) {
        throw new Exception("No es tu turno.");
    }

    // Comprobar que la nueva posición tenga formato FEN básico
    if (
        !preg_match(
            '/^[rnbqkpRNBQKP1-8\/]+ [wb] (?:-|K?Q?k?q?) (?:-|[a-h][36]) [0-9]+ [0-9]+$/',
            $fenNuevo
        )
    ) {
        throw new Exception("La posición recibida no es válida.");
    }

    if (
        ($secciones[1] ?? "") === ($fenNuevo ? explode(" ", $fenNuevo)[1] ?? "" : "")
    ) {
        throw new Exception("El turno no se actualizó correctamente.");
    }

    // Determinar el siguiente número de movimiento
    $sql = "SELECT COALESCE(MAX(numero_movimiento), 0) + 1 AS siguiente
            FROM movimientos
            WHERE partida_id = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("i", $partida["id"]);
    $stmt->execute();

    $numero = (int)$stmt->get_result()->fetch_assoc()["siguiente"];
    $stmt->close();

    // Guardar movimiento
    $sql = "INSERT INTO movimientos
            (
                partida_id,
                jugador_id,
                numero_movimiento,
                origen,
                destino,
                pieza,
                notacion,
                fen_resultante
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "iiisssss",
        $partida["id"],
        $usuario,
        $numero,
        $origen,
        $destino,
        $pieza,
        $notacion,
        $fenNuevo
    );

    $stmt->execute();
    $stmt->close();

    // Actualizar el tablero y el turno
    $nuevoTurno = explode(" ", $fenNuevo)[1];

    $sql = "UPDATE partidas
            SET fen = ?,
                turno = ?
            WHERE id = ?";

    $turnoTexto = $nuevoTurno === "w" ? "blancas" : "negras";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ssi",
        $fenNuevo,
        $turnoTexto,
        $partida["id"]
    );

    $stmt->execute();
    $stmt->close();

    $conexion->commit();

    responder(200, [
        "ok" => true,
        "mensaje" => "Movimiento guardado correctamente.",
        "numero_movimiento" => $numero
    ]);

} catch (Throwable $e) {

    $conexion->rollback();

    error_log($e->getMessage());

    responder(400, [
        "ok" => false,
        "error" => $e->getMessage()
    ]);

}

?>
