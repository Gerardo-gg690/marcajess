<?php
include "config/conexion.php";

$sql = "
SELECT 
    t.nombre,
    m.fecha,
    m.hora_entrada,
    m.hora_salida,
    m.latitud,
    m.longitud
FROM marcajes m
JOIN trabajadores t ON m.trabajador_id = t.id
ORDER BY m.fecha DESC, m.hora_entrada DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Marcajes Registrados</title>
    <style>
        body { font-family: Arial; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background: #333; color: white; }
    </style>
</head>
<body>

<h2>Marcajes de Trabajadores</h2>

<table>
    <tr>
        <th>Nombre</th>
        <th>Fecha</th>
        <th>Entrada</th>
        <th>Salida</th>
        <th>Latitud</th>
        <th>Longitud</th>
    </tr>

    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['fecha'] ?></td>
        <td><?= $row['hora_entrada'] ?></td>
        <td><?= $row['hora_salida'] ?? '-' ?></td>
        <td><?= $row['latitud'] ?></td>
        <td><?= $row['longitud'] ?></td>
    </tr>
    <?php endwhile; ?>

</table>

</body>
</html>