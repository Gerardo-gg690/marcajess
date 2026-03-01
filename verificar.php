<?php
session_start();
include "../config/conexion.php";

$correo = $_POST['correo'];
$clave  = $_POST['clave'];

$q = $conn->query("SELECT * FROM admin WHERE correo='$correo' AND password='$clave'");

if ($q->num_rows == 1) {
    $_SESSION['admin'] = $correo;
    header("Location: panel.php");
} else {
    echo "Correo o contraseña incorrectos";
}