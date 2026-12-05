
<?php

require_once "../models/conexion.php";
require_once "../models/ingredientes.php";

$conexion = Conexion::conectar();

$categorias = $conexion->query("SELECT * FROM categorias");

$ingredientes = Ingredientes::obtenerTodos();

require_once "../vistas/crear.view.php";

?>
