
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
    responder(401, ["ok" => false, "error" => "Debes iniciar sesión."]);
}

$usuario = (int) $_SESSION["id"];
$codigo = strtoupper(trim($_GET["codigo"] ?? ""));

$sql = "SELECT id, jugador_blancas, jugador_negras,
               estado, fen, turno
        FROM partidas
        WHERE codigo = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();

$partida = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$partida) {
    responder(404, ["ok" => false, "error" => "Partida no encontrada."]);
}

if (
    $usuario != $partida["jugador_blancas"] &&
    $usuario != $partida["jugador_negras"]
) {
    responder(403, ["ok" => false, "error" => "No tienes acceso."]);
}

$sql = "SELECT numero_movimiento, origen, destino,
               pieza, notacion, fecha_movimiento
        FROM movimientos
        WHERE partida_id = ?
        ORDER BY numero_movimiento ASC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $partida["id"]);
$stmt->execute();

$resultado = $stmt->get_result();

$movimientos = [];

while ($fila = $resultado->fetch_assoc()) {
    $movimientos[] = $fila;
}

$stmt->close();

responder(200, [
    "ok" => true,
    "fen" => $partida["fen"],
    "turno" => $partida["turno"],
    "estado" => $partida["estado"],
    "movimientos" => $movimientos
]);

?>
