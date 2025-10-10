<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel - Cafetería LenSaYa</title>
  <link rel="stylesheet" href="index.css">
</head>
<body>
  <div class="contenedor">
    <h2>Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?> </h2>
    <p>Has iniciado sesión correctamente.</p>
    <a href="logout.php" class="btn">Ingresar</a>
  </div>
</body>
</html>