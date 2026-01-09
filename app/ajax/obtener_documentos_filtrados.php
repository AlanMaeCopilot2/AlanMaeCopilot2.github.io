<?php
/**
 * AJAX: Obtener documentos filtrados para el calendario
 */
header('Content-Type: application/json');
session_start();

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(["status" => "error", "message" => "Sesión no válida"]);
    exit;
}

require_once "../modelos/Documento.php";
require_once "../config/database.php";

try {
    $usuario_id = $_SESSION['usuario_id'];
    $mes_filtro = $_GET['mes'] ?? null; // Format: YYYY-MM
    $tipo_filtro = $_GET['tipo'] ?? null; // tipo_documento_id
    
    $documento = new Documento();
    
    // Obtener todos los documentos del usuario
    $sql = "SELECT d.*, t.nombre as tipo_nombre, es.nombre as estado_nombre
            FROM documentos d
            LEFT JOIN tipos_documentos t ON d.tipo_documento_id = t.id_tipo
            LEFT JOIN estados_documentos es ON d.estado_documento_id = es.id_estado
            WHERE d.usuario_id = :usuario_id";
    
    $params = [':usuario_id' => $usuario_id];
    
    // Filtrar por mes si se especifica
    if ($mes_filtro) {
        $sql .= " AND DATE_FORMAT(d.fecha_vencimiento, '%Y-%m') = :mes";
        $params[':mes'] = $mes_filtro;
    }
    
    // Filtrar por tipo si se especifica
    if ($tipo_filtro) {
        $sql .= " AND d.tipo_documento_id = :tipo";
        $params[':tipo'] = (int)$tipo_filtro;
    }
    
    $sql .= " AND d.fecha_vencimiento IS NOT NULL ORDER BY d.fecha_vencimiento ASC";
    
    $stmt = $documento->conn->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    
    $stmt->execute();
    $documentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        "status" => "success",
        "documentos" => $documentos,
        "filtro_mes" => $mes_filtro,
        "filtro_tipo" => $tipo_filtro
    ]);
    
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
