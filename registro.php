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
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO usuario (usuario, email, password) VALUES ('$usuario', '$email', '$password')";
if ($conn->query($sql) === TRUE) {
    header("Location: PaginaEduc1.php");
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>

</body>
</html>