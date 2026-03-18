<?php
include("conexion.php");
session_start();

// Verificar que el usuario esté logueado
if(!isset($_SESSION['usuario'])){
    header("Location: ../login.php");
    exit();
}

$usuario_id = $_SESSION['usuario'];
$libro_id = $_POST['libro_id'];
$cantidad = intval($_POST['cantidad']);

// Traer precio del libro y verificar existencia
$res = $conn->query("SELECT precio, cantidad FROM libros WHERE id=$libro_id");
if($res->num_rows == 0){
    header("Location: ../index.php?carrito=error");
    exit();
}
$libro = $res->fetch_assoc();

// Validar stock
if($cantidad > $libro['cantidad']){
    $cantidad = $libro['cantidad']; // limitar a la cantidad disponible
}

$total = $libro['precio'] * $cantidad;

// Verificar si ya está en el carrito
$check = $conn->query("SELECT * FROM carrito WHERE usuario_id=$usuario_id AND libro_id=$libro_id");
if($check->num_rows > 0){
    // Actualizar cantidad y total
    $conn->query("UPDATE carrito SET cantidad=cantidad+$cantidad, total=total+$total WHERE usuario_id=$usuario_id AND libro_id=$libro_id");
} else {
    // Insertar nuevo registro
    $conn->query("INSERT INTO carrito(usuario_id, libro_id, cantidad, total) VALUES($usuario_id, $libro_id, $cantidad, $total)");
}

// Redirigir con mensaje de éxito
header("Location: ../index.php?carrito=success");
exit();
?>