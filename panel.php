<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
include "../config/conexion.php";

$fecha = $_GET['fecha'] ?? date("Y-m-d");

$q = $conn->query("
SELECT t.nombre, m.fecha, m.hora_entrada, m.hora_salida, m.latitud, m.longitud
FROM marcajes m
JOIN trabajadores t ON t.id = m.trabajador_id
WHERE m.fecha='$fecha'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Panel Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container mt-4">

<h2 class="text-center">📋 Panel de Marcajes</h2>

<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <input type="date" name="fecha" value="<?= $fecha ?>" class="form-control">
    </div>
    <div class="col-md-2">
        <button class="btn btn-primary">Filtrar</button>
    </div>
</form>

<a href="../exportar_pdf.php" class="btn btn-danger mb-3">📄 Exportar PDF</a>
<a href="logout.php" class="btn btn-secondary mb-3 float-end">Salir</a>

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>Nombre</th>
<th>Entrada</th>
<th>Salida</th>
<th>Mapa</th>
</tr>
</thead>

<tbody>
<?php while($r = $q->fetch_assoc()) { ?>
<tr>
<td><?= $r['nombre'] ?></td>
<td><?= $r['hora_entrada'] ?></td>
<td><?= $r['hora_salida'] ?></td>
<td>
<a target="_blank"
href="https://www.google.com/maps?q=<?= $r['latitud'] ?>,<?= $r['longitud'] ?>">
📍 Ver
</a>
</td>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</body>
</html>