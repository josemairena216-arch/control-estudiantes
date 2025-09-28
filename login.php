<?php
session_start();
include "conexion.php"; // tu conexión a la BD

$usuario = $_POST['usuario'] ?? '';
$password = $_POST['password'] ?? '';
$anio    = $_POST['anio'] ?? null;

$stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario=? AND password=?");
$stmt->bind_param("ss", $usuario, $password);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user) {
    $_SESSION['usuario'] = $user['usuario'];
    $_SESSION['role'] = $user['role'];

    if($user['role'] === 'viewer') {
        // Guardamos el carnet y el año seleccionado
        $_SESSION['carnet'] = $usuario;
        $_SESSION['anio'] = $anio;
    }

    echo json_encode(['success'=>true, 'role'=>$user['role']]);
} else {
    echo json_encode(['success'=>false]);
}
?>