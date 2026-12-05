<?php

require_once "../models/producto.php";

$productos = Producto::obtenerTodos();

require_once "../vistas/index.view.php";

?>
