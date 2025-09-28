<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "ppp";

$conexion = new mysqli($servername, $username, $password, $dbname);

if ($conexion->connect_error) {
    die("❌ Error de conexión: " . $conexion->connect_error);
}
// echo "✅ Conexión exitosa a la base de datos '$dbname'";
?>