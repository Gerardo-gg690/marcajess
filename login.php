<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark">

<div class="container mt-5">
<div class="card p-4 col-md-4 mx-auto">
<h3 class="text-center">🔐 Admin</h3>

<form action="verificar.php" method="POST">
    <input type="email" name="correo" class="form-control mb-3" placeholder="Correo" required>
    <input type="password" name="clave" class="form-control mb-3" placeholder="Contraseña" required>
    <button class="btn btn-primary w-100">Entrar</button>
</form>

</div>
</div>

</body>
</html>