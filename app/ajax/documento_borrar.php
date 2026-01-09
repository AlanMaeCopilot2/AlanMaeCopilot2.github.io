<?php
/**
 * AJAX: Eliminar documento
 */
header('Content-Type: application/json');
session_start();

try {
    require_once "../controladores/DocumentoController.php";

    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(["status" => "error", "message" => "Sesión no válida"]);
        exit;
    }

    $usuario_id = $_SESSION['usuario_id'];
    $id_documento = $_GET['id'] ?? null;

    if (!$id_documento) {
        echo json_encode(["status" => "error", "message" => "ID no válido"]);
        exit;
    }

    $controller = new DocumentoController();
    $resultado = $controller->eliminarDocumento($id_documento, $usuario_id);

    echo json_encode($resultado);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
