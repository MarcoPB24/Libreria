<?php
session_start();
include("conexion.php");

$email = $_POST['email'];
$password = $_POST['password'];

$res = $conn->query("SELECT * FROM usuarios WHERE email='$email'");
$user = $res->fetch_assoc();

if($user && password_verify($password,$user['password'])){
    $_SESSION['usuario']=$user['id'];
    header("Location: ../index.php");
}else{
    echo "Error login";
}
?>