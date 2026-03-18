<?php
session_start();
include("php/conexion.php");

// Verificar login
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario'];

// Traer libros del carrito del usuario
$result = $conn->query("
    SELECT c.id as carrito_id, l.titulo, l.autor, l.precio, c.cantidad, c.total
    FROM carrito c
    INNER JOIN libros l ON c.libro_id = l.id
    WHERE c.usuario_id = $usuario_id
");

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mi Carrito</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
<div class="container">
    <a href="index.php" class="navbar-brand">📚 Librería</a>
    <a href="logout.php" class="btn btn-danger">Salir</a>
</div>
</nav>

<div class="container mt-4">
<h2 class="mb-4">🛒 Mi Carrito</h2>

<?php
if(isset($_GET['msg'])){
    $msg = $_GET['msg'];
    if($msg == "removed"){
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                ⚠️ Libro eliminado del carrito
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
    }
}
?>

<?php if($result->num_rows > 0): ?>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Título</th>
            <th>Autor</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['titulo']); ?></td>
            <td><?php echo htmlspecialchars($row['autor']); ?></td>
            <td>$<?php echo number_format($row['precio'],2); ?></td>
            <td><?php echo $row['cantidad']; ?></td>
            <td>$<?php echo number_format($row['total'],2); ?></td>
            <td>
                <a href="php/eliminar_carrito.php?id=<?php echo $row['carrito_id']; ?>" class="btn btn-sm btn-danger">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php else: ?>
<p class="text-center">Tu carrito está vacío</p>
<?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>