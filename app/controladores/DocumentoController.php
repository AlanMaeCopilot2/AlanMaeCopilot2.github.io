<?php
/**
 * Controlador de Documentos
 * Maneja la lógica de negocio para documentos personales
 * Con soporte para tipos específicos de documentos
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
     * Obtener documento específico - con datos de tabla tipo-específica
     */
    public function obtenerDocumento($id_documento, $usuario_id) {
        try {
            $documento = $this->modelo->obtenerPorId($id_documento, $usuario_id);
            
            if (!$documento) {
                return ["error" => "Documento no encontrado"];
            }

            $tipo_id = (int)$documento['tipo_documento_id'];

            // Obtener datos específicos según tipo
            $datos_especificos = [];
            switch($tipo_id) {
                case 1:
                    $datos_especificos = $this->modelo->obtenerPasaporte($id_documento);
                    break;
                case 2:
                    $datos_especificos = $this->modelo->obtenerCedula($id_documento);
                    break;
                case 3:
                    $datos_especificos = $this->modelo->obtenerLicencia($id_documento);
                    break;
                case 4:
                    $datos_especificos = $this->modelo->obtenerVisa($id_documento);
                    break;
                case 5:
                    $datos_especificos = $this->modelo->obtenerTitulo($id_documento);
                    break;
                case 6:
                    $datos_especificos = $this->modelo->obtenerActa($id_documento);
                    break;
                case 7:
                    $datos_especificos = $this->modelo->obtenerPoder($id_documento);
                    break;
            }

            // Combinar datos base con específicos
            return array_merge($documento, $datos_especificos ?: []);
        } catch (Exception $e) {
            return ["error" => $e->getMessage()];
        }
    }

    /**
     * Crear documento - detecta tipo y llama al método correspondiente
     */
    public function crearDocumento($datos, $usuario_id) {
        try {
            if (empty($datos['tipo_documento_id'])) {
                return ["status" => "error", "message" => "Tipo de documento requerido"];
            }

            $tipo_id = (int)$datos['tipo_documento_id'];
            
            // Crear documento base - incluir TODOS los campos genéricos
            $data_base = [
                'usuario_id' => $usuario_id,
                'tipo_documento_id' => $tipo_id,
                'numero' => $datos['numero'] ?? null,
                'pais_emisor' => $datos['pais_emisor'] ?? null,
                'fecha_emision' => $datos['fecha_emision'] ?? null,
                'fecha_vencimiento' => $datos['fecha_vencimiento'] ?? null,
                'estado_documento_id' => $datos['estado_documento_id'] ?? 1,
                'ubicacion_original' => $datos['ubicacion_original'] ?? null,
                'deposito_digital' => $datos['deposito_digital'] ?? null,
                'url_gestion' => $datos['url_gestion'] ?? null,
                'costo_estimado' => $datos['costo_estimado'] ?? null,
                'notas' => $datos['notas'] ?? null,
            ];

            $id_documento = $this->modelo->crear($data_base);
            
            if (!$id_documento) {
                return ["status" => "error", "message" => "Error al crear documento base"];
            }

            // Crear registro en tabla específica según tipo
            switch($tipo_id) {
                case 1: // Pasaporte
                    $this->modelo->crearPasaporte($id_documento, $datos);
                    break;
                case 2: // Cédula
                    $this->modelo->crearCedula($id_documento, $datos);
                    break;
                case 3: // Licencia
                    $this->modelo->crearLicencia($id_documento, $datos);
                    break;
                case 4: // Visa
                    $this->modelo->crearVisa($id_documento, $datos);
                    break;
                case 5: // Título
                    $this->modelo->crearTitulo($id_documento, $datos);
                    break;
                case 6: // Acta
                    $this->modelo->crearActa($id_documento, $datos);
                    break;
                case 7: // Poder
                    $this->modelo->crearPoder($id_documento, $datos);
                    break;
            }

            return ["status" => "success", "message" => "Documento creado correctamente", "id" => $id_documento];
        } catch (Exception $e) {
            return ["status" => "error", "message" => $e->getMessage()];
        }
    }

    /**
     * Actualizar documento - detecta tipo y llama al método correspondiente
     */
    public function actualizarDocumento($id_documento, $datos, $usuario_id) {
        try {
            // Verificar que el documento pertenece al usuario
            $doc = $this->modelo->obtenerPorId($id_documento, $usuario_id);
            if (!$doc) {
                return ["status" => "error", "message" => "Documento no encontrado"];
            }

            $tipo_id = (int)$doc['tipo_documento_id'];

            // Actualizar datos base - INCLUIR TODOS LOS CAMPOS GENÉRICOS
            $data_base = [
                'numero' => $datos['numero'] ?? null,
                'pais_emisor' => $datos['pais_emisor'] ?? null,
                'fecha_emision' => $datos['fecha_emision'] ?? null,
                'fecha_vencimiento' => $datos['fecha_vencimiento'] ?? null,
                'estado_documento_id' => $datos['estado_documento_id'] ?? 1,
                'ubicacion_original' => $datos['ubicacion_original'] ?? null,
                'deposito_digital' => $datos['deposito_digital'] ?? null,
                'url_gestion' => $datos['url_gestion'] ?? null,
                'costo_estimado' => $datos['costo_estimado'] ?? null,
                'notas' => $datos['notas'] ?? null,
            ];
            
            $this->modelo->actualizar($id_documento, $data_base);

            // Actualizar en tabla específica según tipo
            switch($tipo_id) {
                case 1:
                    $this->modelo->actualizarPasaporte($id_documento, $datos);
                    break;
                case 2:
                    $this->modelo->actualizarCedula($id_documento, $datos);
                    break;
                case 3:
                    $this->modelo->actualizarLicencia($id_documento, $datos);
                    break;
                case 4:
                    $this->modelo->actualizarVisa($id_documento, $datos);
                    break;
                case 5:
                    $this->modelo->actualizarTitulo($id_documento, $datos);
                    break;
                case 6:
                    $this->modelo->actualizarActa($id_documento, $datos);
                    break;
                case 7:
                    $this->modelo->actualizarPoder($id_documento, $datos);
                    break;
            }

            return ["status" => "success", "message" => "Documento actualizado correctamente"];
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
