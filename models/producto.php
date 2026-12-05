
<?php

require_once "conexion.php";

class producto {

    public static function obtenerTodos() {
        $conexion = Conexion::conectar();

        $sql = "SELECT * FROM productos";
        $resultado = $conexion->query($sql);

        return $resultado;
    }
    public static function obtenerIngredientes($id_producto) {
        $conexion = Conexion::conectar();

        $sql = "SELECT ingredientes.nombre,
                       producto_ingrediente.cantidad,
                       producto_ingrediente.unidad
                FROM producto_ingrediente
                INNER JOIN ingredientes
                ON producto_ingrediente.id_ingredientes = ingredientes.id
                WHERE producto_ingrediente.id_productos = $id_producto";

        return $conexion->query($sql);
    }
}
