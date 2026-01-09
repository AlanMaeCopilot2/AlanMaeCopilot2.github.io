<?php
header('Content-Type: application/json');

try {
    require_once __DIR__ . "/../controladores/LoginController.php";

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $correo = $_POST['correo'] ?? '';
        $clave = $_POST['clave'] ?? '';

        if (empty($correo) || empty($clave)) {
            echo json_encode(["status" => "error", "message" => "Correo y contraseña son requeridos"]);
            exit;
        }

        $loginController = new LoginController();
        $resultado = $loginController->autenticar($correo, $clave);
        echo json_encode($resultado);
    } else {
        echo json_encode(["status" => "error", "message" => "Método no permitido"]);
    }
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "Error del servidor: " . $e->getMessage()]);
}
