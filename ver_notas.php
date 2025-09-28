<?php
session_start();
include("conexion.php"); // $conexion es la variable de conexión

// Validación de acceso
if(!isset($_SESSION['usuario']) || $_SESSION['role'] !== 'viewer'){
    die("Acceso denegado");
}

$carnet = $_SESSION['carnet'] ?? '';

// Obtener nombre del estudiante desde la base de datos
$nombreEstudiante = "Invitado"; // valor por defecto
$queryNombre = $conexion->query("SELECT nombre FROM dto_students WHERE carnet='$carnet' LIMIT 1");
if($queryNombre && $row = $queryNombre->fetch_assoc()){
    $nombreEstudiante = $row['nombre'];
}

// Año que viene desde el login y está guardado en sesión
$anio = $_SESSION['anio'] ?? date('Y'); 

?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notas del Año <?= $anio ?></title>
<style>
    /* Estilo similar al login */
    body {
        font-family: Arial, sans-serif;
        background-color: #0D47A1;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
    }
    #notas-container {
        background-color: #ffffff;
        padding: 30px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        width: 600px;
    }
    h1, h3 {
        color: #0D47A1;
        text-align: center;
    }
    p {
        text-align: center;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }
    table, th, td {
        border: 1px solid #0D47A1;
    }
    th, td {
        padding: 8px;
        text-align: center;
    }
    th {
        background-color: #0D47A1;
        color: white;
    }
</style>
</head>
<body>
<div id="notas-container">
    <h1>Notas del Año <?= $anio ?></h1>
    <p>Bienvenido <?= htmlspecialchars($nombreEstudiante) ?></p>

<?php
// Traer semestres distintos
$semestres = $conexion->query("SELECT DISTINCT ciclo FROM dto_students WHERE carnet='$carnet' AND anio=$anio ORDER BY ciclo");

while($sem = $semestres->fetch_assoc()){
    $semestre_num = ($sem['ciclo'] % 2 == 1) ? '1' : '2';
    echo "<h3>Semestre $semestre_num</h3>";

    $notas = $conexion->query("SELECT materia, nota FROM dto_students WHERE carnet='$carnet' AND anio=$anio AND ciclo=".$sem['ciclo']);

    echo "<table><tr><th>Materia</th><th>Nota</th></tr>";

    $total = 0; $count = 0;
    while($r = $notas->fetch_assoc()){
        echo "<tr><td>{$r['materia']}</td><td>{$r['nota']}</td></tr>";
        $total += $r['nota'];
        $count++;
    }

    $promedio = $count ? round($total/$count,2) : 0;
    echo "<tr><td><b>Promedio</b></td><td><b>$promedio</b></td></tr>";
    echo "</table><br>";
}
?>
</div>
</body>
</html>