<?php
/**
 * AJAX: Obtener campos dinámicos para un tipo de documento
 */
header('Content-Type: application/json');
session_start();

try {
    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(["status" => "error", "message" => "Sesión no válida"]);
        exit;
    }

    $tipo_id = $_GET['tipo'] ?? null;
    
    if (!$tipo_id) {
        echo json_encode(["status" => "error", "message" => "Tipo de documento requerido"]);
        exit;
    }

    $campos_config = require "../config/campos_documentos.php";
    
    if (!isset($campos_config[$tipo_id])) {
        echo json_encode(["status" => "error", "message" => "Tipo de documento no existe"]);
        exit;
    }

    $tipo = $campos_config[$tipo_id];
    
    echo json_encode([
        "status" => "success",
        "nombre" => $tipo['nombre'],
        "icono" => $tipo['icono'],
        "campos" => $tipo['campos']
    ]);
    
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
