<?php
require_once __DIR__ . "/../modelos/Usuario.php";

class RegistroController {
    public function registrar($nombre, $correo, $clave) {
        $usuarioModel = new Usuario();
        $exito = $usuarioModel->registrar($nombre, $correo, $clave);

        if ($exito) {
            return ["status" => "success", "message" => "Usuario registrado correctamente"];
        } else {
            return ["status" => "error", "message" => "Error al registrar usuario"];
        }
    }
}