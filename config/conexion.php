<?php
class Conexion {
    public static function conectar(){
        $servidor = "localhosrt";
        $usuario = "root";
        $clave = "";
        $bd ="deportes360vacia"

        $conexion = new mysqli($servidor, $usuario, $clave, $bd);

        if ($conexion -> connect_error) {
            die("Error en la conexion: " . $conexion->connect_error);
        }
            return $conexion
    }
}

?>