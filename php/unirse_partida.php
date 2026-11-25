
<?php

session_start();

require_once "../config/conexion.php";

if (!isset($_SESSION["id"])) {
    header("Location: ../iniciar_sesion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../panel.php");
    exit;
}

if (
    !isset($_POST["csrf_token"], $_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Solicitud no válida.");
}

$codigo = strtoupper(trim($_POST["codigo"] ?? ""));
$jugador = (int) $_SESSION["id"];

if (!preg_match('/^[A-F0-9]{8}$/', $codigo)) {
    header("Location: ../panel.php?error=codigo");
    exit;
}

try {

    $conexion->begin_transaction();

    // Bloquear la partida mientras se une el jugador
    $sql = "SELECT id, jugador_blancas,
            jugador_negras, estado
            FROM partidas
            WHERE codigo = ?
            FOR UPDATE";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $partida = $resultado->fetch_assoc();

    $stmt->close();

    if (!$partida) {
        throw new Exception("Partida no encontrada.");
    }

    if ($partida["estado"] !== "esperando") {
        throw new Exception("La partida ya comenzó o terminó.");
    }

    if ((int)$partida["jugador_blancas"] === $jugador) {
        throw new Exception("No puedes unirte a tu propia partida.");
    }

    if ($partida["jugador_negras"] !== null) {
        throw new Exception("La partida ya tiene dos jugadores.");
    }

    // Registrar al segundo jugador
    $sql = "UPDATE partidas
            SET jugador_negras = ?,
                estado = 'en_juego'
            WHERE id = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        "ii",
        $jugador,
        $partida["id"]
    );

    $stmt->execute();
    $stmt->close();

    $conexion->commit();

    header("Location: ../sala.php?codigo=" . urlencode($codigo));
    exit;

} catch (Throwable $e) {

    $conexion->rollback();

    error_log($e->getMessage());

    $mensaje = $e->getMessage();

    if (in_array($mensaje, [
        "Partida no encontrada.",
        "La partida ya comenzó o terminó.",
        "No puedes unirte a tu propia partida.",
        "La partida ya tiene dos jugadores."
    ])) {
        header("Location: ../panel.php?error=" . urlencode($mensaje));
    } else {
        header("Location: ../panel.php?error=general");
    }

    exit;
}
?>
