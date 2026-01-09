<?php
require_once __DIR__ . "/../controladores/RegistroController.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $clave = $_POST['clave'] ?? '';

    $registroController = new RegistroController();
    $resultado = $registroController->registrar($nombre, $correo, $clave);

    header('Content-Type: application/json');
    echo json_encode($resultado);
}