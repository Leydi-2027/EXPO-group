<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
</head>
<body>

<h1>Bienvenida <?php echo $_SESSION['usuario']; ?> 👋</h1>

<p>Este es tu perfil.</p>

<a href="logout.php">Cerrar sesión</a>

</body>
</html>