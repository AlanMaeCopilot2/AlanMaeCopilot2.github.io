<?php
/**
 * Modelo Documento
 * Maneja todas las operaciones CRUD para documentos personales
 */

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/DocumentoTipos.php";

class Documento {
    use DocumentoTipos;
    private $conn;
    private $tabla = "documentos";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    /**
     * Obtener todos los documentos de un usuario
     */
    public function obtenerPorUsuario($usuario_id, $tipo_documento_id = null) {
        $sql = "SELECT 
                d.*,
                td.nombre as tipo_nombre,
                td.dias_alerta,
                ed.nombre as estado_nombre,
                ed.color as estado_color
                FROM " . $this->tabla . " d
                LEFT JOIN tipos_documento td ON d.tipo_documento_id = td.id_tipo
                LEFT JOIN estados_documento ed ON d.estado_documento_id = ed.id_estado
                WHERE d.usuario_id = :usuario_id";
        
        if ($tipo_documento_id) {
            $sql .= " AND d.tipo_documento_id = :tipo_documento_id";
        }
        
        $sql .= " ORDER BY d.fecha_vencimiento ASC";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':usuario_id', $usuario_id);
            
            if ($tipo_documento_id) {
                $stmt->bindParam(':tipo_documento_id', $tipo_documento_id);
            }
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error al obtener documentos: " . $e->getMessage());
        }
    }

    /**
     * Obtener documento por ID
     */
    public function obtenerPorId($id_documento, $usuario_id) {
        $sql = "SELECT 
                d.*,
                td.nombre as tipo_nombre,
                td.dias_alerta,
                ed.nombre as estado_nombre
                FROM " . $this->tabla . " d
                LEFT JOIN tipos_documento td ON d.tipo_documento_id = td.id_tipo
                LEFT JOIN estados_documento ed ON d.estado_documento_id = ed.id_estado
                WHERE d.id_documento = :id_documento AND d.usuario_id = :usuario_id";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error al obtener documento: " . $e->getMessage());
        }
    }

    /**
     * Crear nuevo documento
     */
    public function crear($data) {
        $sql = "INSERT INTO " . $this->tabla . " (
                usuario_id, tipo_documento_id, numero, pais_emisor,
                fecha_emision, fecha_vencimiento, estado_documento_id,
                ubicacion_original, deposito_digital, url_gestion,
                costo_estimado, notas
                ) VALUES (
                :usuario_id, :tipo_documento_id, :numero, :pais_emisor,
                :fecha_emision, :fecha_vencimiento, :estado_documento_id,
                :ubicacion_original, :deposito_digital, :url_gestion,
                :costo_estimado, :notas
                )";
        
        try {
            $stmt = $this->conn->prepare($sql);
            
            // Preparar variables para bindParam
            $usuario_id = $data['usuario_id'];
            $tipo_documento_id = $data['tipo_documento_id'];
            $numero = $data['numero'] ?? null;
            $pais_emisor = $data['pais_emisor'] ?? null;
            $fecha_emision = $data['fecha_emision'] ?? null;
            $fecha_vencimiento = $data['fecha_vencimiento'] ?? null;
            $estado_documento_id = $data['estado_documento_id'] ?? 1;
            $ubicacion_original = $data['ubicacion_original'] ?? null;
            $deposito_digital = $data['deposito_digital'] ?? null;
            $url_gestion = $data['url_gestion'] ?? null;
            $costo_estimado = $data['costo_estimado'] ?? null;
            $notas = $data['notas'] ?? null;
            
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->bindParam(':tipo_documento_id', $tipo_documento_id);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':pais_emisor', $pais_emisor);
            $stmt->bindParam(':fecha_emision', $fecha_emision);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':estado_documento_id', $estado_documento_id);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            $stmt->bindParam(':deposito_digital', $deposito_digital);
            $stmt->bindParam(':url_gestion', $url_gestion);
            $stmt->bindParam(':costo_estimado', $costo_estimado);
            $stmt->bindParam(':notas', $notas);
            
            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch (Exception $e) {
            throw new Exception("Error al crear documento: " . $e->getMessage());
        }
    }

    /**
     * Actualizar documento
     */
    public function actualizar($id_documento, $data) {
        $sql = "UPDATE " . $this->tabla . " SET 
                numero = :numero,
                pais_emisor = :pais_emisor,
                fecha_emision = :fecha_emision,
                fecha_vencimiento = :fecha_vencimiento,
                estado_documento_id = :estado_documento_id,
                ubicacion_original = :ubicacion_original,
                deposito_digital = :deposito_digital,
                url_gestion = :url_gestion,
                costo_estimado = :costo_estimado,
                notas = :notas
                WHERE id_documento = :id_documento";
        
        try {
            $stmt = $this->conn->prepare($sql);
            
            // Preparar variables
            $numero = $data['numero'] ?? null;
            $pais_emisor = $data['pais_emisor'] ?? null;
            $fecha_emision = $data['fecha_emision'] ?? null;
            $fecha_vencimiento = $data['fecha_vencimiento'] ?? null;
            $estado_documento_id = $data['estado_documento_id'] ?? 1;
            $ubicacion_original = $data['ubicacion_original'] ?? null;
            $deposito_digital = $data['deposito_digital'] ?? null;
            $url_gestion = $data['url_gestion'] ?? null;
            $costo_estimado = $data['costo_estimado'] ?? null;
            $notas = $data['notas'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':pais_emisor', $pais_emisor);
            $stmt->bindParam(':fecha_emision', $fecha_emision);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':estado_documento_id', $estado_documento_id);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            $stmt->bindParam(':deposito_digital', $deposito_digital);
            $stmt->bindParam(':url_gestion', $url_gestion);
            $stmt->bindParam(':costo_estimado', $costo_estimado);
            $stmt->bindParam(':notas', $notas);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al actualizar documento: " . $e->getMessage());
        }
    }

    /**
     * Eliminar documento
     */
    public function eliminar($id_documento, $usuario_id) {
        $sql = "DELETE FROM " . $this->tabla . " 
                WHERE id_documento = :id_documento AND usuario_id = :usuario_id";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->bindParam(':usuario_id', $usuario_id);
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al eliminar documento: " . $e->getMessage());
        }
    }

    /**
     * Obtener documentos próximos a vencer
     */
    public function obtenerProximosAVencer($usuario_id, $dias = 30) {
        $sql = "SELECT 
                d.*,
                td.nombre as tipo_nombre,
                td.dias_alerta,
                ed.nombre as estado_nombre,
                ed.color as estado_color,
                DATEDIFF(d.fecha_vencimiento, CURDATE()) as dias_restantes
                FROM " . $this->tabla . " d
                LEFT JOIN tipos_documento td ON d.tipo_documento_id = td.id_tipo
                LEFT JOIN estados_documento ed ON d.estado_documento_id = ed.id_estado
                WHERE d.usuario_id = :usuario_id
                AND d.fecha_vencimiento IS NOT NULL
                AND DATEDIFF(d.fecha_vencimiento, CURDATE()) <= :dias
                AND DATEDIFF(d.fecha_vencimiento, CURDATE()) >= -365
                AND (d.estado_documento_id IS NULL OR d.estado_documento_id != 3)
                ORDER BY d.fecha_vencimiento ASC";
        
        try {
            error_log("DEBUG SQL: " . $sql);
            error_log("DEBUG Params - usuario_id: " . $usuario_id . ", dias: " . $dias);
            
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->bindParam(':dias', $dias, PDO::PARAM_INT);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            error_log("DEBUG - Resultados encontrados: " . count($result));
            if (count($result) > 0) {
                foreach ($result as $row) {
                    error_log("DEBUG - Doc: ID=" . $row['id_documento'] . ", Tipo=" . $row['tipo_nombre'] . ", Fecha=" . $row['fecha_vencimiento'] . ", Dias=" . $row['dias_restantes']);
                }
            }
            
            return $result;
        } catch (Exception $e) {
            error_log("ERROR en obtenerProximosAVencer: " . $e->getMessage());
            throw new Exception("Error al obtener documentos próximos a vencer: " . $e->getMessage());
        }
    }

    /**
     * Obtener documentos vencidos
     */
    public function obtenerVencidos($usuario_id) {
        $sql = "SELECT 
                d.*,
                td.nombre as tipo_nombre,
                ed.nombre as estado_nombre,
                DATEDIFF(CURDATE(), d.fecha_vencimiento) as dias_vencidos
                FROM " . $this->tabla . " d
                LEFT JOIN tipos_documento td ON d.tipo_documento_id = td.id_tipo
                LEFT JOIN estados_documento ed ON d.estado_documento_id = ed.id_estado
                WHERE d.usuario_id = :usuario_id
                AND d.fecha_vencimiento IS NOT NULL
                AND d.fecha_vencimiento < CURDATE()
                ORDER BY d.fecha_vencimiento DESC";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':usuario_id', $usuario_id);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error al obtener documentos vencidos: " . $e->getMessage());
        }
    }

    /**
     * Guardar archivo (archivo cargado)
     */
    public function guardarArchivo($file, $id_documento) {
        if (!isset($file) || $file['error'] !== 0) {
            return null;
        }

        $directorio = __DIR__ . "/../../public/archivos/";
        
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $nombre = uniqid() . "_" . basename($file['name']);
        $ruta = $directorio . $nombre;

        if (move_uploaded_file($file['tmp_name'], $ruta)) {
            return $nombre;
        }
        
        return null;
    }

    /**
     * Guardar campos extra (dinámicos) para un documento
     */
    public function guardarCamposExtra($id_documento, $campos) {
        $sql = "INSERT INTO documentos_campos_extra (documento_id, nombre_campo, valor) 
                VALUES (:id_documento, :nombre_campo, :valor)";
        
        try {
            $stmt = $this->conn->prepare($sql);
            
            foreach ($campos as $nombre => $valor) {
                $id_doc = $id_documento;
                $nombre_campo = $nombre;
                $valor_campo = $valor;
                
                $stmt->bindParam(':id_documento', $id_doc);
                $stmt->bindParam(':nombre_campo', $nombre_campo);
                $stmt->bindParam(':valor', $valor_campo);
                $stmt->execute();
            }
            
            return true;
        } catch (Exception $e) {
            throw new Exception("Error al guardar campos extra: " . $e->getMessage());
        }
    }

    /**
     * Actualizar campos extra (dinámicos) de un documento
     */
    public function actualizarCamposExtra($id_documento, $campos) {
        try {
            // Primero eliminar campos existentes
            $sql = "DELETE FROM documentos_campos_extra WHERE documento_id = :id_documento";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            
            // Luego guardar nuevos campos
            return $this->guardarCamposExtra($id_documento, $campos);
        } catch (Exception $e) {
            throw new Exception("Error al actualizar campos extra: " . $e->getMessage());
        }
    }

    /**
     * Obtener campos extra de un documento
     */
    public function obtenerCamposExtra($id_documento) {
        $sql = "SELECT nombre_campo, valor FROM documentos_campos_extra 
                WHERE documento_id = :id_documento";
        
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            
            $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $campos = [];
            
            foreach ($resultados as $row) {
                $campos[$row['nombre_campo']] = $row['valor'];
            }
            
            return $campos;
        } catch (Exception $e) {
            throw new Exception("Error al obtener campos extra: " . $e->getMessage());
        }
    }

    /**
     * Obtener todos los tipos de documentos
     */
    public function obtenerTiposDocumento() {
        try {
            $sql = "SELECT * FROM tipos_documento ORDER BY nombre ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error al obtener tipos de documento: " . $e->getMessage());
        }
    }

    /**
     * Obtener todos los estados de documentos
     */
    public function obtenerEstadosDocumento() {
        try {
            $sql = "SELECT * FROM estados_documento ORDER BY nombre ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            throw new Exception("Error al obtener estados: " . $e->getMessage());
        }
    }
}
?>
