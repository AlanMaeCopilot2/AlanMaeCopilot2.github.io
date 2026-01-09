<?php
/**
 * Extensión de Documento: Métodos específicos por tipo
 * Estos métodos se usan desde Documento.php
 */

trait DocumentoTipos {
    
    /**
     * PASAPORTE (Tipo 1)
     */
    public function crearPasaporte($id_documento, $datos) {
        $sql = "INSERT INTO pasaportes (id_documento, numero, pais_emisor, fecha_emision, fecha_vencimiento, ubicacion_original, url_gestion)
                VALUES (:id_documento, :numero, :pais_emisor, :fecha_emision, :fecha_vencimiento, :ubicacion_original, :url_gestion)";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero = $datos['numero'] ?? null;
            $pais_emisor = $datos['pais_emisor'] ?? null;
            $fecha_emision = $datos['fecha_emision'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            $url_gestion = $datos['url_gestion'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':pais_emisor', $pais_emisor);
            $stmt->bindParam(':fecha_emision', $fecha_emision);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            $stmt->bindParam(':url_gestion', $url_gestion);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al crear pasaporte: " . $e->getMessage());
        }
    }

    public function obtenerPasaporte($id_documento) {
        $sql = "SELECT * FROM pasaportes WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            throw new Exception("Error al obtener pasaporte: " . $e->getMessage());
        }
    }

    public function actualizarPasaporte($id_documento, $datos) {
        $sql = "UPDATE pasaportes SET numero = :numero, pais_emisor = :pais_emisor, 
                fecha_emision = :fecha_emision, fecha_vencimiento = :fecha_vencimiento,
                ubicacion_original = :ubicacion_original, url_gestion = :url_gestion
                WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero = $datos['numero'] ?? null;
            $pais_emisor = $datos['pais_emisor'] ?? null;
            $fecha_emision = $datos['fecha_emision'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            $url_gestion = $datos['url_gestion'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':pais_emisor', $pais_emisor);
            $stmt->bindParam(':fecha_emision', $fecha_emision);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            $stmt->bindParam(':url_gestion', $url_gestion);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al actualizar pasaporte: " . $e->getMessage());
        }
    }

    /**
     * CÉDULA (Tipo 2)
     */
    public function crearCedula($id_documento, $datos) {
        $sql = "INSERT INTO cedulas (id_documento, numero, fecha_nacimiento, pais_emisor, fecha_vencimiento, ubicacion_original)
                VALUES (:id_documento, :numero, :fecha_nacimiento, :pais_emisor, :fecha_vencimiento, :ubicacion_original)";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero = $datos['numero'] ?? null;
            $fecha_nacimiento = $datos['fecha_nacimiento'] ?? null;
            $pais_emisor = $datos['pais_emisor'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
            $stmt->bindParam(':pais_emisor', $pais_emisor);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al crear cédula: " . $e->getMessage());
        }
    }

    public function obtenerCedula($id_documento) {
        $sql = "SELECT * FROM cedulas WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            throw new Exception("Error al obtener cédula: " . $e->getMessage());
        }
    }

    public function actualizarCedula($id_documento, $datos) {
        $sql = "UPDATE cedulas SET numero = :numero, fecha_nacimiento = :fecha_nacimiento, 
                pais_emisor = :pais_emisor, fecha_vencimiento = :fecha_vencimiento,
                ubicacion_original = :ubicacion_original
                WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero = $datos['numero'] ?? null;
            $fecha_nacimiento = $datos['fecha_nacimiento'] ?? null;
            $pais_emisor = $datos['pais_emisor'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
            $stmt->bindParam(':pais_emisor', $pais_emisor);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al actualizar cédula: " . $e->getMessage());
        }
    }

    /**
     * LICENCIA (Tipo 3)
     */
    public function crearLicencia($id_documento, $datos) {
        $sql = "INSERT INTO licencias (id_documento, numero, pais_emisor, fecha_emision, fecha_vencimiento, categoria, restricciones, ubicacion_original)
                VALUES (:id_documento, :numero, :pais_emisor, :fecha_emision, :fecha_vencimiento, :categoria, :restricciones, :ubicacion_original)";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero = $datos['numero'] ?? null;
            $pais_emisor = $datos['pais_emisor'] ?? null;
            $fecha_emision = $datos['fecha_emision'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $categoria = $datos['categoria'] ?? null;
            $restricciones = $datos['restricciones'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':pais_emisor', $pais_emisor);
            $stmt->bindParam(':fecha_emision', $fecha_emision);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':restricciones', $restricciones);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al crear licencia: " . $e->getMessage());
        }
    }

    public function obtenerLicencia($id_documento) {
        $sql = "SELECT * FROM licencias WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            throw new Exception("Error al obtener licencia: " . $e->getMessage());
        }
    }

    public function actualizarLicencia($id_documento, $datos) {
        $sql = "UPDATE licencias SET numero = :numero, pais_emisor = :pais_emisor,
                fecha_emision = :fecha_emision, fecha_vencimiento = :fecha_vencimiento,
                categoria = :categoria, restricciones = :restricciones, ubicacion_original = :ubicacion_original
                WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero = $datos['numero'] ?? null;
            $pais_emisor = $datos['pais_emisor'] ?? null;
            $fecha_emision = $datos['fecha_emision'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $categoria = $datos['categoria'] ?? null;
            $restricciones = $datos['restricciones'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':pais_emisor', $pais_emisor);
            $stmt->bindParam(':fecha_emision', $fecha_emision);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':categoria', $categoria);
            $stmt->bindParam(':restricciones', $restricciones);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al actualizar licencia: " . $e->getMessage());
        }
    }

    /**
     * VISA (Tipo 4)
     */
    public function crearVisa($id_documento, $datos) {
        $sql = "INSERT INTO visas (id_documento, numero, tipo_visa, pais_destino, numero_entradas, fecha_emision, fecha_vencimiento, url_gestion)
                VALUES (:id_documento, :numero, :tipo_visa, :pais_destino, :numero_entradas, :fecha_emision, :fecha_vencimiento, :url_gestion)";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero = $datos['numero'] ?? null;
            $tipo_visa = $datos['tipo_visa'] ?? null;
            $pais_destino = $datos['pais_destino'] ?? null;
            $numero_entradas = $datos['numero_entradas'] ?? null;
            $fecha_emision = $datos['fecha_emision'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $url_gestion = $datos['url_gestion'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':tipo_visa', $tipo_visa);
            $stmt->bindParam(':pais_destino', $pais_destino);
            $stmt->bindParam(':numero_entradas', $numero_entradas);
            $stmt->bindParam(':fecha_emision', $fecha_emision);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':url_gestion', $url_gestion);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al crear visa: " . $e->getMessage());
        }
    }

    public function obtenerVisa($id_documento) {
        $sql = "SELECT * FROM visas WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            throw new Exception("Error al obtener visa: " . $e->getMessage());
        }
    }

    public function actualizarVisa($id_documento, $datos) {
        $sql = "UPDATE visas SET numero = :numero, tipo_visa = :tipo_visa,
                pais_destino = :pais_destino, numero_entradas = :numero_entradas,
                fecha_emision = :fecha_emision, fecha_vencimiento = :fecha_vencimiento, url_gestion = :url_gestion
                WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero = $datos['numero'] ?? null;
            $tipo_visa = $datos['tipo_visa'] ?? null;
            $pais_destino = $datos['pais_destino'] ?? null;
            $numero_entradas = $datos['numero_entradas'] ?? null;
            $fecha_emision = $datos['fecha_emision'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $url_gestion = $datos['url_gestion'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':tipo_visa', $tipo_visa);
            $stmt->bindParam(':pais_destino', $pais_destino);
            $stmt->bindParam(':numero_entradas', $numero_entradas);
            $stmt->bindParam(':fecha_emision', $fecha_emision);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':url_gestion', $url_gestion);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al actualizar visa: " . $e->getMessage());
        }
    }

    /**
     * TÍTULO (Tipo 5)
     */
    public function crearTitulo($id_documento, $datos) {
        $sql = "INSERT INTO titulos (id_documento, nombre_titulo, institucion, numero_registro, fecha_expedicion, archivo_nombre, ubicacion_original)
                VALUES (:id_documento, :nombre_titulo, :institucion, :numero_registro, :fecha_expedicion, :archivo_nombre, :ubicacion_original)";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $nombre_titulo = $datos['nombre_titulo'] ?? null;
            $institucion = $datos['institucion'] ?? null;
            $numero_registro = $datos['numero_registro'] ?? null;
            $fecha_expedicion = $datos['fecha_expedicion'] ?? null;
            $archivo_nombre = $datos['archivo_nombre'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':nombre_titulo', $nombre_titulo);
            $stmt->bindParam(':institucion', $institucion);
            $stmt->bindParam(':numero_registro', $numero_registro);
            $stmt->bindParam(':fecha_expedicion', $fecha_expedicion);
            $stmt->bindParam(':archivo_nombre', $archivo_nombre);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al crear título: " . $e->getMessage());
        }
    }

    public function obtenerTitulo($id_documento) {
        $sql = "SELECT * FROM titulos WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            throw new Exception("Error al obtener título: " . $e->getMessage());
        }
    }

    public function actualizarTitulo($id_documento, $datos) {
        $sql = "UPDATE titulos SET nombre_titulo = :nombre_titulo, institucion = :institucion,
                numero_registro = :numero_registro, fecha_expedicion = :fecha_expedicion,
                archivo_nombre = :archivo_nombre, ubicacion_original = :ubicacion_original
                WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $nombre_titulo = $datos['nombre_titulo'] ?? null;
            $institucion = $datos['institucion'] ?? null;
            $numero_registro = $datos['numero_registro'] ?? null;
            $fecha_expedicion = $datos['fecha_expedicion'] ?? null;
            $archivo_nombre = $datos['archivo_nombre'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':nombre_titulo', $nombre_titulo);
            $stmt->bindParam(':institucion', $institucion);
            $stmt->bindParam(':numero_registro', $numero_registro);
            $stmt->bindParam(':fecha_expedicion', $fecha_expedicion);
            $stmt->bindParam(':archivo_nombre', $archivo_nombre);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al actualizar título: " . $e->getMessage());
        }
    }

    /**
     * ACTA (Tipo 6)
     */
    public function crearActa($id_documento, $datos) {
        $sql = "INSERT INTO actas (id_documento, tipo_acta, numero_acta, libro, tomo, folio, fecha_expedicion, archivo_nombre, ubicacion_original)
                VALUES (:id_documento, :tipo_acta, :numero_acta, :libro, :tomo, :folio, :fecha_expedicion, :archivo_nombre, :ubicacion_original)";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $tipo_acta = $datos['tipo_acta'] ?? null;
            $numero_acta = $datos['numero_acta'] ?? null;
            $libro = $datos['libro'] ?? null;
            $tomo = $datos['tomo'] ?? null;
            $folio = $datos['folio'] ?? null;
            $fecha_expedicion = $datos['fecha_expedicion'] ?? null;
            $archivo_nombre = $datos['archivo_nombre'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':tipo_acta', $tipo_acta);
            $stmt->bindParam(':numero_acta', $numero_acta);
            $stmt->bindParam(':libro', $libro);
            $stmt->bindParam(':tomo', $tomo);
            $stmt->bindParam(':folio', $folio);
            $stmt->bindParam(':fecha_expedicion', $fecha_expedicion);
            $stmt->bindParam(':archivo_nombre', $archivo_nombre);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al crear acta: " . $e->getMessage());
        }
    }

    public function obtenerActa($id_documento) {
        $sql = "SELECT * FROM actas WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            throw new Exception("Error al obtener acta: " . $e->getMessage());
        }
    }

    public function actualizarActa($id_documento, $datos) {
        $sql = "UPDATE actas SET tipo_acta = :tipo_acta, numero_acta = :numero_acta,
                libro = :libro, tomo = :tomo, folio = :folio, fecha_expedicion = :fecha_expedicion,
                archivo_nombre = :archivo_nombre, ubicacion_original = :ubicacion_original
                WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $tipo_acta = $datos['tipo_acta'] ?? null;
            $numero_acta = $datos['numero_acta'] ?? null;
            $libro = $datos['libro'] ?? null;
            $tomo = $datos['tomo'] ?? null;
            $folio = $datos['folio'] ?? null;
            $fecha_expedicion = $datos['fecha_expedicion'] ?? null;
            $archivo_nombre = $datos['archivo_nombre'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':tipo_acta', $tipo_acta);
            $stmt->bindParam(':numero_acta', $numero_acta);
            $stmt->bindParam(':libro', $libro);
            $stmt->bindParam(':tomo', $tomo);
            $stmt->bindParam(':folio', $folio);
            $stmt->bindParam(':fecha_expedicion', $fecha_expedicion);
            $stmt->bindParam(':archivo_nombre', $archivo_nombre);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al actualizar acta: " . $e->getMessage());
        }
    }

    /**
     * PODER (Tipo 7)
     */
    public function crearPoder($id_documento, $datos) {
        $sql = "INSERT INTO poderes (id_documento, numero_poder, nombre_apoderado, alcance_poder, notaria, fecha_otorgamiento, fecha_vencimiento, ubicacion_original)
                VALUES (:id_documento, :numero_poder, :nombre_apoderado, :alcance_poder, :notaria, :fecha_otorgamiento, :fecha_vencimiento, :ubicacion_original)";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero_poder = $datos['numero_poder'] ?? null;
            $nombre_apoderado = $datos['nombre_apoderado'] ?? null;
            $alcance_poder = $datos['alcance_poder'] ?? null;
            $notaria = $datos['notaria'] ?? null;
            $fecha_otorgamiento = $datos['fecha_otorgamiento'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero_poder', $numero_poder);
            $stmt->bindParam(':nombre_apoderado', $nombre_apoderado);
            $stmt->bindParam(':alcance_poder', $alcance_poder);
            $stmt->bindParam(':notaria', $notaria);
            $stmt->bindParam(':fecha_otorgamiento', $fecha_otorgamiento);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al crear poder: " . $e->getMessage());
        }
    }

    public function obtenerPoder($id_documento) {
        $sql = "SELECT * FROM poderes WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_documento', $id_documento);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            throw new Exception("Error al obtener poder: " . $e->getMessage());
        }
    }

    public function actualizarPoder($id_documento, $datos) {
        $sql = "UPDATE poderes SET numero_poder = :numero_poder, nombre_apoderado = :nombre_apoderado,
                alcance_poder = :alcance_poder, notaria = :notaria, fecha_otorgamiento = :fecha_otorgamiento,
                fecha_vencimiento = :fecha_vencimiento, ubicacion_original = :ubicacion_original
                WHERE id_documento = :id_documento";
        try {
            $stmt = $this->conn->prepare($sql);
            $id_doc = $id_documento;
            $numero_poder = $datos['numero_poder'] ?? null;
            $nombre_apoderado = $datos['nombre_apoderado'] ?? null;
            $alcance_poder = $datos['alcance_poder'] ?? null;
            $notaria = $datos['notaria'] ?? null;
            $fecha_otorgamiento = $datos['fecha_otorgamiento'] ?? null;
            $fecha_vencimiento = $datos['fecha_vencimiento'] ?? null;
            $ubicacion_original = $datos['ubicacion_original'] ?? null;
            
            $stmt->bindParam(':id_documento', $id_doc);
            $stmt->bindParam(':numero_poder', $numero_poder);
            $stmt->bindParam(':nombre_apoderado', $nombre_apoderado);
            $stmt->bindParam(':alcance_poder', $alcance_poder);
            $stmt->bindParam(':notaria', $notaria);
            $stmt->bindParam(':fecha_otorgamiento', $fecha_otorgamiento);
            $stmt->bindParam(':fecha_vencimiento', $fecha_vencimiento);
            $stmt->bindParam(':ubicacion_original', $ubicacion_original);
            
            return $stmt->execute();
        } catch (Exception $e) {
            throw new Exception("Error al actualizar poder: " . $e->getMessage());
        }
    }
}
?>
