<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
</head>
<body>

    <?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pagina_educ";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Error de conexión: " . $conn->connect_error); }

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$sql_verifica = "SELECT * FROM usuario WHERE usuario='$usuario'";
$result = $conn->query($sql_verifica);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        $_SESSION['usuario'] = $usuario;

        header("Location: PaginaEduc1.php");
        exit();
    } else {
        echo "<p style='color:red;'>Contraseña incorrecta</p>";
    }
} else {
    echo "<p style='color:red;'>Usuario no encontrado</p>";
}
$conn->close();
?>

</body>
</html>