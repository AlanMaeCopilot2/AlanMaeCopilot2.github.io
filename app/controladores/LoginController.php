<?php
require_once __DIR__ . "/../modelos/Usuario.php";
require_once __DIR__ . "/../helpers/session.php";

class LoginController {
    public function autenticar($correo, $clave) {
        $usuarioModel = new Usuario();
        $usuario = $usuarioModel->login($correo, $clave);

        if ($usuario) {
            iniciarSesion($usuario);
            return ["status" => "success", "message" => "Login correcto"];
        } else {
            return ["status" => "error", "message" => "Credenciales inválidas"];
        }
    }
}