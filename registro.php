<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registro</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body class="bg-light d-flex align-items-center" style="min-height:100vh;">

<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow-lg border-0">
<div class="card-body p-4">

<h3 class="text-center mb-4">📝 Crear Cuenta</h3>

<form action="php/registro_usuario.php" method="POST">

<!-- NOMBRE -->
<div class="mb-3">
<label class="form-label">Nombre</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-person"></i></span>
<input type="text" name="nombre" class="form-control" required>
</div>
</div>

<!-- EMAIL -->
<div class="mb-3">
<label class="form-label">Correo</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-envelope"></i></span>
<input type="email" name="email" class="form-control" required>
</div>
</div>

<!-- PASSWORD -->
<div class="mb-3">
<label class="form-label">Contraseña</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-lock"></i></span>
<input type="password" id="password" name="password" class="form-control" required>
</div>
<small id="msg"></small>
</div>

<!-- DIRECCIÓN -->
<div class="mb-3">
<label class="form-label">Dirección</label>
<input type="text" name="direccion" class="form-control">
</div>

<!-- TELÉFONO -->
<div class="mb-3">
<label class="form-label">Teléfono</label>
<input type="text" name="telefono" class="form-control">
</div>

<!-- BOTÓN -->
<button class="btn btn-success w-100">Registrarse</button>

</form>

<hr>

<p class="text-center">
¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a>
</p>

</div>
</div>

</div>
</div>
</div>

<script src="js/validacion.js"></script>

</body>
</html>