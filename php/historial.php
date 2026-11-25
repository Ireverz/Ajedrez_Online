
<?php
session_start();

require_once "../config/conexion.php";

if (!isset($_SESSION["id"])) {
    header("Location: ../iniciar_sesion.php");
    exit;
}

$idUsuario = (int)$_SESSION["id"];

$sql = "SELECT
            p.codigo,
            p.resultado,
            p.estado,
            p.fecha_inicio,
            p.fecha_fin,
            blancas.nombre AS jugador_blancas,
            negras.nombre AS jugador_negras
        FROM partidas p
        INNER JOIN usuarios blancas
            ON p.jugador_blancas = blancas.id
        LEFT JOIN usuarios negras
            ON p.jugador_negras = negras.id
        WHERE
            p.jugador_blancas = ?
            OR p.jugador_negras = ?
        ORDER BY p.fecha_inicio DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $idUsuario, $idUsuario);
$stmt->execute();

$partidas = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de partidas</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>

<h1>Mi historial de ajedrez</h1>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Código</th>
            <th>Blancas</th>
            <th>Negras</th>
            <th>Resultado</th>
            <th>Estado</th>
            <th>Fecha de inicio</th>
            <th>Fecha de finalización</th>
        </tr>
    </thead>

    <tbody>

    <?php while ($fila = $partidas->fetch_assoc()): ?>

        <tr>
            <td>
                <?= htmlspecialchars($fila["codigo"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($fila["jugador_blancas"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($fila["jugador_negras"] ?? "Esperando jugador") ?>
            </td>

            <td>
                <?= htmlspecialchars($fila["resultado"] ?? "Sin resultado") ?>
            </td>

            <td>
                <?= htmlspecialchars($fila["estado"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($fila["fecha_inicio"]) ?>
            </td>

            <td>
                <?= htmlspecialchars($fila["fecha_fin"] ?? "Pendiente") ?>
            </td>
        </tr>

    <?php endwhile; ?>

    </tbody>
</table>

<br>

<a href="../panel.php">Volver al panel</a>

</body>
</html>
