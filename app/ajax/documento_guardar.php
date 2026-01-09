<?php
/**
 * AJAX: Guardar o actualizar documento
 * Maneja creación/actualización con o sin archivos
 */
header('Content-Type: application/json');
session_start();

try {
    require_once "../controladores/DocumentoController.php";

    if (!isset($_SESSION['usuario_id'])) {
        echo json_encode(["status" => "error", "message" => "Sesión no válida"]);
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(["status" => "error", "message" => "Método no permitido"]);
        exit;
    }

    $usuario_id = $_SESSION['usuario_id'];
    $id_documento = $_POST['id_documento'] ?? null;
    $controller = new DocumentoController();

    // Manejar carga de archivo con nombre único
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == UPLOAD_ERR_OK) {
        $archivo_temp = $_FILES['archivo']['tmp_name'];
        $archivo_nombre_original = $_FILES['archivo']['name'];
        
        // Generar nombre único: doc_usuario_id_timestamp.extension
        $ext = pathinfo($archivo_nombre_original, PATHINFO_EXTENSION);
        $archivo_nuevo = 'doc_' . $usuario_id . '_' . uniqid() . '.' . $ext;
        
        // Establecer en POST para que el controlador lo procese
        $_POST['archivo_nombre'] = $archivo_nuevo;
        
        // Guardar archivo en directorio público
        $directorio = __DIR__ . "/../../public/archivos/";
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }
        
        $ruta_destino = $directorio . $archivo_nuevo;
        if (!move_uploaded_file($archivo_temp, $ruta_destino)) {
            echo json_encode(["status" => "error", "message" => "Error al guardar archivo"]);
            exit;
        }
    }

    // CALCULAR AUTOMÁTICAMENTE EL ESTADO BASADO EN LA FECHA DE VENCIMIENTO
    $fechaVencimiento = $_POST['fecha_vencimiento'] ?? null;
    if ($fechaVencimiento) {
        try {
            $hoy = new DateTime();
            $vencimiento = new DateTime($fechaVencimiento);
            $interval = $hoy->diff($vencimiento);
            $diasRestantes = $interval->invert === 0 ? $interval->days : -$interval->days;
            
            // 1=Vigente, 2=Próximo a vencer, 3=Vencido, 4=En trámite
            if ($diasRestantes < 0) {
                $_POST['estado_documento_id'] = 3; // Vencido
            } elseif ($diasRestantes <= 7) {
                $_POST['estado_documento_id'] = 2; // Próximo a vencer
            } else {
                $_POST['estado_documento_id'] = 1; // Vigente
            }
        } catch (Exception $ex) {
            $_POST['estado_documento_id'] = 1; // Vigente por defecto si hay error
        }
    } else {
        $_POST['estado_documento_id'] = 1; // Vigente por defecto si no hay fecha
    }

    if ($id_documento) {
        // Actualizar
        $resultado = $controller->actualizarDocumento($id_documento, $_POST, $usuario_id);
    } else {
        // Crear
        $resultado = $controller->crearDocumento($_POST, $usuario_id);
    }

    echo json_encode($resultado);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
