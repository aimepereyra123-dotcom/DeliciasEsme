
<?php

require_once "conexion.php";

class Ingredientes {

    public static function obtenerTodos() {
        $conexion = Conexion::conectar();

        $sql = "SELECT * FROM ingredientes";
        return $conexion->query($sql);
    }

    public static function guardar($nombre) {
        $conexion = Conexion::conectar();

        $sql = "INSERT INTO ingredientes (nombre) VALUES (?)";
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param("s", $nombre);

        return $consulta->execute();
    }

    public static function eliminar($id) {
        $conexion = Conexion::conectar();

        $sql = "DELETE FROM producto_ingrediente WHERE id_ingredientes = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param("i", $id);

        if (!$consulta->execute()) {
            return false;
        }

        $sql = "DELETE FROM ingredientes WHERE id = ?";
        $consulta = $conexion->prepare($sql);
        $consulta->bind_param("i", $id);

        return $consulta->execute();
    }
}