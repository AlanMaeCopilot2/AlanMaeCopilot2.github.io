<?php
require_once __DIR__ . "/../config/database.php";

class Usuario {
    private $conn;
    private $tabla = "usuarios";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->conectar();
    }

    public function login($correo, $clave) {
        $query = "SELECT * FROM " . $this->tabla . " WHERE correo = :correo LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":correo", $correo);
        $stmt->execute();

        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($usuario && password_verify($clave, $usuario['clave_hash'])) {
            return $usuario;
        }
        return false;
    }

    public function registrar($nombre, $correo, $clave) {
        $query = "INSERT INTO " . $this->tabla . " (nombre, correo, clave_hash) 
                  VALUES (:nombre, :correo, :clave_hash)";
        $stmt = $this->conn->prepare($query);

        $clave_hash = password_hash($clave, PASSWORD_BCRYPT);

        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":correo", $correo);
        $stmt->bindParam(":clave_hash", $clave_hash);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}