<?php
$conn = new mysqli("localhost","root","","libreria");

if($conn->connect_error){
    die("Error conexión");
}
?>