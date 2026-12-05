
<?php

require_once "../models/conexion.php";

$conexion = Conexion::conectar();

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$id_categoria = $_POST['id_categoria'];

// GUARDAR PRODUCTO
$consulta = $conexion->prepare(
    "INSERT INTO productos (nombre, precio, id_categoria)
     VALUES (?, ?, ?)"
);

$consulta->bind_param("sdi", $nombre, $precio, $id_categoria);

if (!$consulta->execute()) {
    die("Error al guardar el producto: " . $consulta->error);
}

$id_producto = $conexion->insert_id;

// GUARDAR INGREDIENTES
if (isset($_POST['ingredientes'])) {

    foreach ($_POST['ingredientes'] as $id_ingrediente => $datos) {

        if (isset($datos['seleccionado'])) {

            $cantidad = $datos['cantidad'];
            $unidad = $datos['unidad'];

            $consulta = $conexion->prepare(
                "INSERT INTO producto_ingrediente
                (id_productos, id_ingredientes, cantidad, unidad)
                VALUES (?, ?, ?, ?)"
            );

            $consulta->bind_param(
                "iids",
                $id_producto,
                $id_ingrediente,
                $cantidad,
                $unidad
            );

            if (!$consulta->execute()) {
                die("Error al guardar el ingrediente: " . $consulta->error);
            }
        }
    }
}

header("Location: index.php");
exit();

?>
