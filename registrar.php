<?php

$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "cafeteria_lensata";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}


$nombre = $_POST['nombre'];
$apellido_paterno = $_POST['apellido_paterno'];
$apellido_materno = $_POST['apellido_materno'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT); 


$sql = "INSERT INTO usuarios (nombre, apellido_paterno, apellido_materno, telefono, correo, contrasena) 
        VALUES ('$nombre', '$apellido_paterno', '$apellido_materno', '$telefono', '$correo', '$contrasena')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Registro exitoso');
            window.location.href = 'index.html';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>