<?php 
session_start(); 
include("php/conexion.php"); // conexión a la BD
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Librería</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
<div class="container">
    <span class="navbar-brand">📚 Librería</span>
    <div>
    <?php if(isset($_SESSION['usuario'])): ?>
        <a href="carrito.php" class="btn btn-light">Carrito</a>
        <a href="logout.php" class="btn btn-danger">Salir</a>
    <?php else: ?>
        <a href="login.php" class="btn btn-light">Login</a>
        <a href="registro.php" class="btn btn-warning">Registro</a>
    <?php endif; ?>
    </div>
</div>
</nav>

<div class="container mt-4">

<!-- Alerts de registro -->
<?php
if(isset($_GET['status'])){
    $status = $_GET['status'];
    if($status == "success"){
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ Usuario creado correctamente
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    } elseif($status == "exists"){
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                ⚠️ El correo ya está registrado
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    } elseif($status == "error"){
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                ❌ Ocurrió un error al registrar
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}
?>
<?php
// Mostrar alert cuando se agrega al carrito
if(isset($_GET['carrito'])){
    $carrito = $_GET['carrito'];
    if($carrito == "success"){
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ Libro agregado al carrito
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    } elseif($carrito == "error"){
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                ❌ Error al agregar al carrito
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>';
    }
}
?>
<h1 class="text-center mt-3">Nuestros Libros</h1>
<div class="row mt-4">
<?php
// Traer libros de la BD
$result = $conn->query("SELECT * FROM libros");

if($result->num_rows > 0){
    while($libro = $result->fetch_assoc()){
        ?>
        <div class="col-md-3 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($libro['titulo']); ?></h5>
                    <p class="card-text">Autor: <?php echo htmlspecialchars($libro['autor']); ?></p>
                    <p class="card-text fw-bold">Precio: $<?php echo number_format($libro['precio'],2); ?></p>
                    
                    <?php if(isset($_SESSION['usuario'])): ?>
                    <form action="php/carrito_process.php" method="POST" class="mt-auto">
                        <input type="hidden" name="usuario_id" value="<?php echo $_SESSION['usuario']; ?>">
                        <input type="hidden" name="libro_id" value="<?php echo $libro['id']; ?>">
                        <div class="mb-2">
                            <input type="number" name="cantidad" value="1" min="1" max="<?php echo $libro['cantidad']; ?>" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Agregar al carrito</button>
                    </form>
                    <?php else: ?>
                    <a href="login.php" class="btn btn-secondary w-100 mt-auto">Inicia sesión para comprar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
} else {
    echo '<p class="text-center">No hay libros disponibles</p>';
}
?>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>