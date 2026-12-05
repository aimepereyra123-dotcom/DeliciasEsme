
<?php

require_once "../models/conexion.php";

$conexion = Conexion::conectar();

$id = $_GET['id'];

$sql = "DELETE FROM producto_ingrediente WHERE id_productos = $id";
$conexion->query($sql);

$sql = "DELETE FROM productos WHERE id = $id";
$conexion->query($sql);

header("Location: index.php");
exit();

?>

