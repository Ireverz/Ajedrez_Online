
<?php

require_once "../config/conexion.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../registro.php");
    exit;
}

$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$password = $_POST["password"] ?? "";

// Validar campos
if ($nombre === "" || $correo === "" || $password === "") {
    header("Location: ../registro.php?error=Completa todos los campos");
    exit;
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../registro.php?error=Correo no valido");
    exit;
}

if (strlen($password) < 8) {
    header("Location: ../registro.php?error=La contraseña debe tener 8 caracteres");
    exit;
}

// Comprobar si el correo ya existe
$sql = "SELECT id FROM usuarios WHERE correo = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows > 0) {
    $stmt->close();
    header("Location: ../registro.php?error=El correo ya esta registrado");
    exit;
}

$stmt->close();

// Encriptar la contraseña
$password_seguro = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// Guardar usuario
$sql = "INSERT INTO usuarios
        (nombre, correo, password)
        VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "sss",
    $nombre,
    $correo,
    $password_seguro
);

if ($stmt->execute()) {

    header("Location: ../iniciar_sesion.php?registro=exitoso");
    exit;

} else {

    header("Location: ../registro.php?error=No se pudo registrar");
    exit;

}

$stmt->close();
$conexion->close();

?>
