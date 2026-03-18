<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Iconos -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body class="bg-light d-flex align-items-center" style="height:100vh;">

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card shadow-lg border-0">
<div class="card-body p-4">

<h3 class="text-center mb-4">🔐 Iniciar Sesión</h3>

<form action="php/login_process.php" method="POST">

<!-- EMAIL -->
<div class="mb-3">
<label class="form-label">Correo</label>
<div class="input-group">
<span class="input-group-text"><i class="bi bi-envelope"></i></span>
<input type="email" name="email" class="form-control" placeholder="correo@ejemplo.com" required>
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

<!-- BOTÓN -->
<button class="btn btn-primary w-100">Ingresar</button>

</form>

<hr>

<p class="text-center">
¿No tienes cuenta? <a href="registro.php">Regístrate</a>
</p>

</div>
</div>

</div>
</div>
</div>

<script src="js/validacion.js"></script>

</body>
</html>