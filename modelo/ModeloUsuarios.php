<?php
require_once __DIR__ . '/../config/conexion.php';

class ModeloUsuarios {
    public static function registrar($nombre, $correo, $contraseña, $rol, $direccion, $telefono, $zona) {
        $conexion = Conexion::conectar();
        $sql = "INSERT INTO usuarios (nombre, correo, contraseña, rol, direccion, telefono, zona) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssss", $nombre, $correo, $contraseña, $rol, $direccion, $telefono, $zona);
        return $stmt->execute();
    }

    public static function login($correo, $contraseña) {
        $conexion = Conexion::conectar();
        $sql = "SELECT * FROM usuarios WHERE correo = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $usuario = $resultado->fetch_assoc();
            if (password_verify($contraseña, $usuario['contraseña'])) {
                return $usuario;
            }
        }
        return false;
    }
}
?>
