
<?php

session_start();

require_once "../config/conexion.php";

// Verificar que exista una sesión
if (!isset($_SESSION["id"])) {
    header("Location: ../iniciar_sesion.php");
    exit;
}

// Solamente aceptar POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../panel.php");
    exit;
}

// Verificar token de seguridad
if (
    !isset($_POST["csrf_token"], $_SESSION["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    die("Solicitud no válida.");
}

$jugador = (int) $_SESSION["id"];

// Posición inicial del ajedrez
$fen = "rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1";

try {

    $creada = false;

    for ($i = 0; $i < 5; $i++) {

        // Generar código aleatorio
        $codigo = strtoupper(bin2hex(random_bytes(4)));

        $sql = "INSERT INTO partidas
                (codigo, jugador_blancas, fen)
                VALUES (?, ?, ?)";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "sis",
            $codigo,
            $jugador,
            $fen
        );

        try {

            $stmt->execute();
            $creada = true;
            $stmt->close();
            break;

        } catch (mysqli_sql_exception $e) {

            $stmt->close();

            // Reintentar si el código ya existe
            if ($e->getCode() != 1062) {
                throw $e;
            }
        }
    }

    if (!$creada) {
        throw new Exception("No se pudo generar un código único.");
    }

    header("Location: ../sala.php?codigo=" . urlencode($codigo));
    exit;

} catch (Throwable $e) {

    error_log($e->getMessage());

    header("Location: ../panel.php?error=crear");
    exit;

}
?>
