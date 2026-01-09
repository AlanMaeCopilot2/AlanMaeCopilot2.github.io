<?php
/**
 * Controlador de Documentos
 * Maneja la lógica de negocio para documentos personales
 */

require_once __DIR__ . "/../modelos/Documento.php";

class DocumentoController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Documento();
    }

    /**
     * Obtener documentos por usuario y tipo
     */
    public function obtenerDocumentos($usuario_id, $tipo_documento_id = null) {
        try {
            return $this->modelo->obtenerPorUsuario($usuario_id, $tipo_documento_id);
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * Obtener documento específico
     */
    public function obtenerDocumento($id_documento, $usuario_id) {
        try {
            $documento = $this->modelo->obtenerPorId($id_documento, $usuario_id);
            
            if ($documento) {
                // Agregar campos dinámicos
                $camposExtra = $this->modelo->obtenerCamposExtra($id_documento);
                $documento['campos_extra'] = $camposExtra;
            }
            
            return $documento;
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * Crear documento
     */
    public function crearDocumento($datos, $usuario_id) {
        try {
            // Validaciones
            if (empty($datos['tipo_documento_id'])) {
                return ["status" => "error", "message" => "Tipo de documento requerido"];
            }

            // Campos fijos que siempre existen
            $camposFijos = ['id_documento', 'tipo_documento_id', 'estado_documento_id', 'notas_adicionales'];
            
            $data = [
                'usuario_id' => $usuario_id,
                'tipo_documento_id' => $datos['tipo_documento_id'],
                'estado_documento_id' => $datos['estado_documento_id'] ?? 1,
                'notas_adicionales' => $datos['notas_adicionales'] ?? null,
            ];

            // Crear documento con campos fijos
            $id = $this->modelo->crear($data);

            if ($id) {
                // Guardar campos dinámicos
                $camposDinamicos = [];
                foreach ($datos as $clave => $valor) {
                    if (!in_array($clave, $camposFijos) && !empty($valor)) {
                        $camposDinamicos[$clave] = $valor;
                    }
                }
                
                if (!empty($camposDinamicos)) {
                    $this->modelo->guardarCamposExtra($id, $camposDinamicos);
                }
                
                return ["status" => "success", "message" => "Documento creado correctamente", "id" => $id];
            }

            return ["status" => "error", "message" => "Error al crear documento"];
        } catch (Exception $e) {
            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

    /**
     * Actualizar documento
     */
    public function actualizarDocumento($id_documento, $datos, $usuario_id) {
        try {
            // Verificar que el documento pertenece al usuario
            $doc = $this->modelo->obtenerPorId($id_documento, $usuario_id);
            if (!$doc) {
                return ["status" => "error", "message" => "Documento no encontrado"];
            }

            // Campos fijos que siempre existen
            $camposFijos = ['id_documento', 'tipo_documento_id', 'estado_documento_id', 'notas_adicionales'];
            
            $data = [
                'estado_documento_id' => $datos['estado_documento_id'] ?? 1,
                'notas_adicionales' => $datos['notas_adicionales'] ?? null,
            ];

            if ($this->modelo->actualizar($id_documento, $data)) {
                // Actualizar campos dinámicos
                $camposDinamicos = [];
                foreach ($datos as $clave => $valor) {
                    if (!in_array($clave, $camposFijos)) {
                        $camposDinamicos[$clave] = $valor;
                    }
                }
                
                if (!empty($camposDinamicos)) {
                    $this->modelo->actualizarCamposExtra($id_documento, $camposDinamicos);
                }
                
                return ["status" => "success", "message" => "Documento actualizado correctamente"];
            }

            return ["status" => "error", "message" => "Error al actualizar documento"];
        } catch (Exception $e) {
            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

    /**
     * Eliminar documento
     */
    public function eliminarDocumento($id_documento, $usuario_id) {
        try {
            // Verificar que el documento pertenece al usuario
            $doc = $this->modelo->obtenerPorId($id_documento, $usuario_id);
            if (!$doc) {
                return ["status" => "error", "message" => "Documento no encontrado"];
            }

            if ($this->modelo->eliminar($id_documento, $usuario_id)) {
                return ["status" => "success", "message" => "Documento eliminado correctamente"];
            }

            return ["status" => "error", "message" => "Error al eliminar documento"];
        } catch (Exception $e) {
            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

    /**
     * Obtener documentos próximos a vencer
     */
    public function obtenerAlertas($usuario_id) {
        try {
            return $this->modelo->obtenerProximosAVencer($usuario_id);
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * Obtener documentos vencidos
     */
    public function obtenerVencidos($usuario_id) {
        try {
            return $this->modelo->obtenerVencidos($usuario_id);
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * Obtener tipos de documentos
     */
    public function obtenerTipos() {
        try {
            return $this->modelo->obtenerTiposDocumento();
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * Obtener estados de documentos
     */
    public function obtenerEstados() {
        try {
            return $this->modelo->obtenerEstadosDocumento();
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }
}
?>
