<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>

	<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pagina_educ";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Error de conexión: " . $conn->connect_error); }

$usuario = $_POST['usuario'];
$nueva_contra = $_POST['nueva_contra'];

// Cifrar la nueva contraseña
$nueva_contra_hash = password_hash($nueva_contra, PASSWORD_DEFAULT);

$nueva_contra = $_POST['nueva_contra'];

if (!preg_match("/^[A-Za-z0-9]{8}$/", $nueva_contra)) {
    die("❌ La nueva contraseña debe tener exactamente 8 caracteres, solo letras y números.");
}

// Verificar si el usuario existe
$sql = "SELECT * FROM usuario WHERE usuario = '$usuario'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $sql_update = "UPDATE usuario SET password='$nueva_contra_hash' WHERE usuario='$usuario'";
    if ($conn->query($sql_update) === TRUE) {
        echo "✅ Contraseña actualizada correctamente. <a href='IniciarSesion.html'>Iniciar sesión</a>";
    } else {
        echo "❌ Error al actualizar la contraseña: " . $conn->error;
    }
} else {
    echo "❌ Usuario no encontrado. <a href='RecuperarContra.html'>Volver</a>";
}

$conn->close();
?>

</body>
</html>