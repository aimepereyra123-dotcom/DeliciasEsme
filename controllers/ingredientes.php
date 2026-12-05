
<?php

require_once "../models/ingredientes.php";

// CONSERVAR EL PRODUCTO QUE SE ESTÁ EDITANDO
$id_producto = $_POST['id_producto'] ?? $_GET['id_producto'] ?? null;

// AGREGAR INGREDIENTE
if (isset($_POST['nombre'])) {

    Ingredientes::guardar($_POST['nombre']);

    // VOLVER A LA LISTA DE INGREDIENTES
    if ($id_producto) {
        header("Location: ingredientes.php?id_producto=" . $id_producto);
    } else {
        header("Location: ingredientes.php");
    }

    exit();
}

// ELIMINAR INGREDIENTE
if (isset($_GET['eliminar'])) {

    Ingredientes::eliminar($_GET['eliminar']);

    if ($id_producto) {
        header("Location: ingredientes.php?id_producto=" . $id_producto);
    } else {
        header("Location: ingredientes.php");
    }

    exit();
}

// MOSTRAR INGREDIENTES
$ingredientes = Ingredientes::obtenerTodos();

require_once "../vistas/ingredientes.view.php";

?>
