<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>

	<?php
session_start(); // Inicia la sesión para poder destruirla

// Elimina todas las variables de sesión
$_SESSION = [];

// Destruye la sesión por completo
session_destroy();

// Redirige al usuario a la página principal
header("Location: PaginaEduc1.php");
exit();
?>


</body>
</html>