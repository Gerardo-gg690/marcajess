<?php
require_once("config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = $conn->real_escape_string($_POST['nombre']);
    $fecha = date("Y-m-d");

    // Buscar si ya existe el trabajador por nombre
    $q = $conn->query("SELECT id FROM trabajadores WHERE nombre='$nombre'");
    $trabajador = $q->fetch_assoc();

    if (!$trabajador) {
        // Crear trabajador nuevo
        $conn->query("INSERT INTO trabajadores (nombre) VALUES ('$nombre')");
        $trabajador_id = $conn->insert_id;
    } else {
        $trabajador_id = $trabajador['id'];
    }

    // Buscar registro del día de hoy
    $q2 = $conn->query("SELECT * FROM marcajes WHERE trabajador_id=$trabajador_id AND fecha='$fecha'");
    $registro = $q2->fetch_assoc();

    if (!$registro) {
        // Primera entrada
        $sql = "INSERT INTO marcajes (trabajador_id, fecha, hora_entrada)
                VALUES ($trabajador_id, '$fecha', NOW())";
        $msg = "✅ Entrada registrada correctamente";
    } else {
        if ($registro['hora_salida'] && $registro['hora_entrada']) {
            echo "<h2 class='text-center text-warning'>⚠️ Ya marcaste entrada y salida hoy</h2>";
            echo "<p class='text-center'><a href='index.php'>Volver</a></p>";
            exit;
        }

        if ($registro['hora_entrada'] && !$registro['hora_salida']) {
            $sql = "UPDATE marcajes SET hora_salida=NOW() WHERE id={$registro['id']}";
            $msg = "✅ Salida registrada correctamente";
        } elseif (!$registro['hora_entrada'] && !$registro['hora_salida']) {
            $sql = "UPDATE marcajes SET hora_entrada=NOW() WHERE id={$registro['id']}";
            $msg = "✅ Entrada registrada correctamente";
        } else {
            echo "<h2 class='text-center text-warning'>⚠️ Error inesperado</h2>";
            exit;
        }
    }

    if ($conn->query($sql)) {
        echo "<h2 class='text-center'>$msg</h2>";
        echo "<p class='text-center'><a href='index.php'>Volver</a></p>";
    } else {
        echo "<h2 class='text-center text-danger'>❌ Error al registrar</h2>";
    }
}
?>