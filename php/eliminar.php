<?php
include("conexion.php");
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: ../login.php");
    exit();
}

$carrito_id = intval($_GET['id']);

// Eliminar registro del carrito
$conn->query("DELETE FROM carrito WHERE id=$carrito_id AND usuario_id=".$_SESSION['usuario']);

header("Location: ../carrito.php?msg=removed");
exit();
?>