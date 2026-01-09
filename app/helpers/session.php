<?php

function iniciarSesion($usuario) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    $_SESSION['usuario_id'] = $usuario['id_usuarios'];
    $_SESSION['usuario_nombre'] = $usuario['nombre'] ?? '';
    $_SESSION['usuario_correo'] = $usuario['correo'] ?? '';
    $_SESSION['autenticado'] = true;
}

function cerrarSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    session_destroy();
}

function estaAutenticado() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    return isset($_SESSION['autenticado']) && $_SESSION['autenticado'] === true;
}

function obtenerUsuarioSesion() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    if (estaAutenticado()) {
        return [
            'id' => $_SESSION['usuario_id'],
            'nombre' => $_SESSION['usuario_nombre'],
            'correo' => $_SESSION['usuario_correo']
        ];
    }
    return null;
}
