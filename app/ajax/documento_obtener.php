<?php
/**
 * AJAX: Obtener documento específico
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
    $documento = $controller->obtenerDocumento($id_documento, $usuario_id);

    if (!$documento) {
        echo json_encode(["status" => "error", "message" => "Documento no encontrado"]);
        exit;
    }

    echo json_encode($documento);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
