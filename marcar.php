<?php
require_once("config/conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $trabajador_id = $_POST['trabajador_id'];

    $sql = "INSERT INTO marcajes (trabajador_id, fecha)
            VALUES ($trabajador_id, NOW())";

    if ($conn->query($sql)) {
        echo "<h2 style='text-align:center;'>✅ Marcaje registrado</h2>";
        echo "<p style='text-align:center;'>
                <a href='index.php'>Volver</a>
              </p>";
    } else {
        echo "Error al marcar";
    }
}
?>