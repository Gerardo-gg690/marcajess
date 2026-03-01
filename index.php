<?php
// index.php
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Marcaje de Asistencia</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">
            <h3 class="text-center mb-4">📌 Marcaje de Asistencia</h3>
            <form action="guardar_marcaje.php" method="POST">
                <div class="mb-3">
                    <label>Nombre completo:</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Escribe tu nombre completo" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">📌 Marcar asistencia</button>
            </form>
        </div>
    </div>
</div>

</body>
</html>