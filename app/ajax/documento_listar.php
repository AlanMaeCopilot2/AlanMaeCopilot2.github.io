<?php
/**
 * AJAX: Listar documentos por tipo
 * ACTUALIZADO: Trae datos de la tabla tipo-específica también
 */
header('Content-Type: application/json');
session_start();

try {
    require_once "../config/database.php";

    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(["status" => "error", "message" => "Sesión no válida"]);
        exit;
    }

    $usuario_id = $_SESSION['usuario_id'];
    $tipo_documento_id = $_GET['tipo'] ?? null;

    $db = new Database();
    $conn = $db->conectar();

    // Consulta base
    $sql = "SELECT 
            d.id_documento,
            d.usuario_id,
            d.tipo_documento_id,
            d.numero,
            d.pais_emisor,
            d.fecha_emision,
            d.fecha_vencimiento,
            d.estado_documento_id,
            d.ubicacion_original,
            d.notas,
            td.nombre as tipo_nombre,
            td.dias_alerta,
            ed.nombre as estado_nombre,
            ed.color as estado_color
            FROM documentos d
            LEFT JOIN tipos_documento td ON d.tipo_documento_id = td.id_tipo
            LEFT JOIN estados_documento ed ON d.estado_documento_id = ed.id_estado
            WHERE d.usuario_id = :usuario_id";

    if ($tipo_documento_id) {
        $sql .= " AND d.tipo_documento_id = :tipo_documento_id";
    }

    $sql .= " ORDER BY d.fecha_vencimiento ASC";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':usuario_id', $usuario_id);
    
    if ($tipo_documento_id) {
        $stmt->bindParam(':tipo_documento_id', $tipo_documento_id);
    }

    $stmt->execute();
    $documentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Ahora, para cada documento, obtener datos de la tabla tipo-específica
    $documentos_completos = [];
    foreach ($documentos as $doc) {
        $tipo_id = (int)$doc['tipo_documento_id'];
        $id_doc = $doc['id_documento'];

        // Mapeo de tipos a tablas
        $tablas_tipo = [
            1 => 'pasaportes',
            2 => 'cedulas',
            3 => 'licencias',
            4 => 'visas',
            5 => 'titulos',
            6 => 'actas',
            7 => 'poderes'
        ];

        // Obtener datos específicos del tipo
        if (isset($tablas_tipo[$tipo_id])) {
            $tabla = $tablas_tipo[$tipo_id];
            $sql_especifico = "SELECT * FROM $tabla WHERE id_documento = :id_documento";
            $stmt_especifico = $conn->prepare($sql_especifico);
            $stmt_especifico->bindParam(':id_documento', $id_doc);
            $stmt_especifico->execute();
            $datos_especificos = $stmt_especifico->fetch(PDO::FETCH_ASSOC);

            if ($datos_especificos) {
                // Mergear datos base con específicos
                $doc = array_merge($doc, $datos_especificos);
            }
        }

        $documentos_completos[] = $doc;
    }

    echo json_encode($documentos_completos);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
