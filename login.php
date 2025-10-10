<?php
session_start();

$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "cafeteria_lensata";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Error en la conexión: " . $conn->connect_error); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $conn->real_escape_string($_POST['correo']);
    $contrasena = $_POST['contrasena'];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo' LIMIT 1";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        if (password_verify($contrasena, $usuario['contrasena'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            $_SESSION['usuario_nombre'] = $usuario['nombre'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('❌ Datos incorrectos'); window.location.href='index.html';</script>";
        }
    } else {
        echo "<script>alert('❌ Usuario no encontrado'); window.location.href='index.html';</script>";
    }
}
$conn->close();
?>