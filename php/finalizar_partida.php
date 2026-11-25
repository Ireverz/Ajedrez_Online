
<?php
session_start();

require_once "../config/conexion.php";

header("Content-Type: application/json");

function responder($ok, $mensaje) {
    echo json_encode([
        "ok" => $ok,
        "mensaje" => $mensaje
    ]);
    exit;
}

if (!isset($_SESSION["id"])) {
    responder(false, "Debes iniciar sesión.");
}

$datos = json_decode(file_get_contents("php://input"), true);

if (!$datos) {
    responder(false, "Datos incorrectos.");
}

$codigo = $datos["codigo"] ?? "";
$resultado = $datos["resultado"] ?? "";
$csrf = $datos["csrf_token"] ?? "";

if (
    !isset($_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $csrf)
) {
    responder(false, "Token de seguridad incorrecto.");
}

$resultadosPermitidos = [
    "blancas_ganan",
    "negras_ganan",
    "empate"
];

if (!in_array($resultado, $resultadosPermitidos, true)) {
    responder(false, "Resultado no válido.");
}

$conexion->begin_transaction();

try {

    $consulta = $conexion->prepare(
        "SELECT * FROM partidas
         WHERE codigo = ?
         FOR UPDATE"
    );

    $consulta->bind_param("s", $codigo);
    $consulta->execute();

    $partida = $consulta->get_result()->fetch_assoc();

    if (!$partida) {
        throw new Exception("Partida no encontrada.");
    }

    $usuario = (int)$_SESSION["id"];

    if (
        $usuario !== (int)$partida["jugador_blancas"] &&
        $usuario !== (int)$partida["jugador_negras"]
    ) {
        throw new Exception("No perteneces a esta partida.");
    }

    if ($partida["estado"] !== "en_juego") {
        throw new Exception("La partida ya terminó o no está activa.");
    }

    $actualizar = $conexion->prepare(
        "UPDATE partidas
         SET estado = 'finalizada',
             resultado = ?,
             fecha_fin = NOW()
         WHERE id = ?"
    );

    $actualizar->bind_param(
        "si",
        $resultado,
        $partida["id"]
    );

    $actualizar->execute();

    $conexion->commit();

    responder(true, "Partida finalizada correctamente.");

} catch (Exception $e) {

    $conexion->rollback();

    responder(false, $e->getMessage());
}
?>
