
<?php

require_once "../models/conexion.php";
$conexion = Conexion::conectar();

// GUARDAR
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (int) $_POST['id'];

    $consulta = $conexion->prepare("UPDATE productos SET nombre=?, precio=?, id_categoria=? WHERE id=?");
    $consulta->bind_param("sdii", $_POST['nombre'], $_POST['precio'], $_POST['id_categoria'], $id);
    $consulta->execute();

    $consulta = $conexion->prepare("DELETE FROM producto_ingrediente WHERE id_productos=?");
    $consulta->bind_param("i", $id);
    $consulta->execute();

    $actualizar = $conexion->prepare("UPDATE ingredientes SET nombre=? WHERE id=?");
    $insertar = $conexion->prepare("INSERT INTO producto_ingrediente (id_productos, id_ingredientes, cantidad, unidad) VALUES (?, ?, ?, ?)");

    foreach ($_POST['ingredientes'] ?? [] as $id_ing => $datos) {
        $id_ing = (int) $id_ing;
        $nombre = trim($datos['nombre']);

        $actualizar->bind_param("si", $nombre, $id_ing);
        $actualizar->execute();

        if (isset($datos['seleccionado'])) {
            $cantidad = (float) ($datos['cantidad'] ?? 0);
            $unidad = $datos['unidad'] ?? '';

            $insertar->bind_param("iids", $id, $id_ing, $cantidad, $unidad);
            $insertar->execute();
        }
    }

    header("Location: index.php");
    exit();
}

// BUSCAR PRODUCTO
$id = (int) ($_GET['id_producto'] ?? $_GET['id'] ?? 0);

if (!$id && isset($_GET['ingrediente_id'])) {
    $id_ingrediente = (int) $_GET['ingrediente_id'];

    $consulta = $conexion->prepare(
        "SELECT id_productos FROM producto_ingrediente
         WHERE id_ingredientes=? ORDER BY id_productos LIMIT 1"
    );
    $consulta->bind_param("i", $id_ingrediente);
    $consulta->execute();
    $relacion = $consulta->get_result()->fetch_assoc();

    if (!$relacion) {
        die("Este ingrediente no está relacionado con ningún producto.");
    }

    $id = (int) $relacion['id_productos'];
}

if (!$id) die("No se recibió el ID del producto.");

$consulta = $conexion->prepare("SELECT * FROM productos WHERE id=?");
$consulta->bind_param("i", $id);
$consulta->execute();
$producto = $consulta->get_result()->fetch_assoc();

if (!$producto) die("No se encontró el producto.");

$categorias = $conexion->query("SELECT * FROM categorias");

$ingredientes = $conexion->query("SELECT i.id, i.nombre, pi.cantidad, pi.unidad, pi.id_ingredientes IS NOT NULL AS seleccionado FROM ingredientes i LEFT JOIN producto_ingrediente pi ON i.id=pi.id_ingredientes AND pi.id_productos=$id");

require_once "../vistas/editar.view.php";

?>
