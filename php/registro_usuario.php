<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$direccion = $_POST['direccion'];
$telefono = $_POST['telefono'];

// Verificar si ya existe el correo
$check = $conn->query("SELECT * FROM usuarios WHERE email='$email'");

if ($check->num_rows > 0) {
    header("Location: ../index.php?status=exists");
    exit();
}

// Insertar usuario
$sql = "INSERT INTO usuarios(nombre,email,password,direccion,telefono)
VALUES('$nombre','$email','$password','$direccion','$telefono')";

if ($conn->query($sql)) {
    header("Location: ../index.php?status=success");
} else {
    header("Location: ../index.php?status=error");
}
?>