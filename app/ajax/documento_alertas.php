<?php
/**
 * AJAX: Obtener alertas de documentos próximos a vencer
 * DEBUG: Logging detallado para debuggear por qué no aparecen alertas
 */
header('Content-Type: application/json');
session_start();

try {
    require_once "../controladores/DocumentoController.php";

    if (!isset($_SESSION['usuario_id'])) {
        error_log("ERROR: Sesión no válida");
        echo json_encode(["status" => "error", "message" => "Sesión no válida"]);
        exit;
    }

    $usuario_id = $_SESSION['usuario_id'];
    error_log("=== ALERTA DEBUG ===");
    error_log("Usuario ID: " . $usuario_id);
    error_log("Fecha actual (CURDATE): " . date('Y-m-d'));
    
    $controller = new DocumentoController();
    $alertas = $controller->obtenerAlertas($usuario_id);
    
    error_log("Alertas obtenidas - Cantidad: " . count((array)$alertas));
    error_log("Alertas JSON: " . json_encode($alertas));
    error_log("=== FIN ALERTA DEBUG ===");

    echo json_encode($alertas);
} catch (Exception $e) {
    error_log("ERROR en documento_alertas.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
