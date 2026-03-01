<?php
require_once("config/conexion.php");

// Fecha actual o filtrada por GET
$fecha = $_GET['fecha'] ?? date("Y-m-d");

// Consulta para obtener trabajadores y sus marcajes del día
$sql = "SELECT 
            t.nombre,
            DATE_FORMAT(m.hora_entrada, '%H:%i:%s') AS hora_entrada,
            DATE_FORMAT(m.hora_salida, '%H:%i:%s') AS hora_salida
        FROM marcajes m
        JOIN trabajadores t ON t.id = m.trabajador_id
        WHERE m.fecha='$fecha'
        ORDER BY t.nombre ASC";

$result = $conn->query($sql);

$fecha_reporte = date("d/m/Y H:i:s");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte de Marcajes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: Arial, sans-serif; margin: 40px; }
.header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; }
.table th { background-color: #222; color: #fff; }
.table td { text-align: center; }
button { margin-top: 20px; padding: 10px 16px; cursor: pointer; }
@media print { button { display: none; } }
</style>
</head>
<body>

<div class="header">
    <h2>EMPRESA XYZ</h2>
    <p>Reporte de Marcajes de Asistencia</p>
</div>

<p><strong>Fecha del reporte:</strong> <?= $fecha_reporte ?></p>
<p><strong>Día de marcajes:</strong> <?= $fecha ?></p>

<button onclick="window.print()" class="btn btn-primary">🖨️ Guardar como PDF</button>

<table class="table table-bordered table-striped mt-3">
<thead class="table-dark">
<tr>
    <th>Nombre</th>
    <th>Hora de Entrada</th>
    <th>Hora de Salida</th>
</tr>
</thead>
<tbody>
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['nombre']}</td>
                <td>".($row['hora_entrada'] ?: '---')."</td>
                <td>".($row['hora_salida'] ?: '---')."</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No hay marcajes registrados</td></tr>";
}
?>
</tbody>
</table>

</body>
</html>