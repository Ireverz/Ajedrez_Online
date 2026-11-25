
<?php

session_start();

$_SESSION = [];

session_destroy();

header("Location: ../iniciar_sesion.php");
exit;

?>
