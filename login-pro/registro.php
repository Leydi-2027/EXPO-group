<?php
include("conexion.php");

$usuario = $_POST['usuario'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

/* Verificar si el usuario ya existe */
$verificar = $conexion->prepare("SELECT id FROM usuarios WHERE usuario = ?");
$verificar->bind_param("s", $usuario);
$verificar->execute();
$resultado = $verificar->get_result();

if($resultado->num_rows > 0){

    echo "El usuario ya existe. <a href='register.html'>Intentar otra vez</a>";

}else{

    /* Insertar usuario */
    $stmt = $conexion->prepare("INSERT INTO usuarios(usuario,email,password) VALUES(?,?,?)");
    $stmt->bind_param("sss", $usuario, $email, $password);

    if($stmt->execute()){

        echo "Registrado correctamente <a href='index.php'>volver</a>";

    }else{

        echo "Error al registrar";

    }
}
?>