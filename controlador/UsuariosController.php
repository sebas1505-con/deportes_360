<?php
require_once __DIR__ . '/../modelo/ModeloUsuarios.php';

class UsuariosController {
    public function registrarUsuario($datos) {
        $contraseñaHash = password_hash($datos['contraseña'], PASSWORD_BCRYPT);
        return ModeloUsuarios::registrar(
            $datos['nombre'],
            $datos['correo'],
            $contraseñaHash,
            $datos['rol'],
            $datos['direccion'] ?? null,
            $datos['telefono'] ?? null,
            $datos['zona'] ?? null
        );
    }

    public function loginUsuario($correo, $contraseña) {
        return ModeloUsuarios::login($correo, $contraseña);
    }
}
?>
