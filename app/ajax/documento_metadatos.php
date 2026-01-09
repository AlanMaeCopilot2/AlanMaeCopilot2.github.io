<?php
/**
 * AJAX: Obtener tipos y estados de documentos
 */
header('Content-Type: application/json');
session_start();

try {
    require_once "../controladores/DocumentoController.php";

    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(["status" => "error", "message" => "Sesión no válida"]);
        exit;
    }

    $controller = new DocumentoController();

    $tipos = $controller->obtenerTipos();
    $estados = $controller->obtenerEstados();

    echo json_encode([
        "tipos" => $tipos,
        "estados" => $estados
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
