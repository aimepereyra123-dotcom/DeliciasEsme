
<?php

require_once "../models/conexion.php";

$conexion = Conexion::conectar();

// GUARDAR MODIFICACIONES
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = (int) $_POST['id'];
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $id_categoria = (int) $_POST['id_categoria'];

    // MODIFICAR PRODUCTO
    $consulta = $conexion->prepare(
        "UPDATE productos
         SET nombre = ?, precio = ?, id_categoria = ?
         WHERE id = ?"
    );

    $consulta->bind_param("sdii", $nombre, $precio, $id_categoria, $id);
    $consulta->execute();

    // BORRAR LAS RELACIONES ANTERIORES DEL PRODUCTO
    $consulta = $conexion->prepare(
        "DELETE FROM producto_ingrediente WHERE id_productos = ?"
    );

    $consulta->bind_param("i", $id);
    $consulta->execute();

    // GUARDAR LOS INGREDIENTES
    if (isset($_POST['ingredientes'])) {

        foreach ($_POST['ingredientes'] as $id_ingrediente => $datos) {

            $id_ingrediente = (int) $id_ingrediente;
            $nombre_ingrediente = trim($datos['nombre']);

            // MODIFICAR NOMBRE DEL INGREDIENTE
            $consulta = $conexion->prepare(
                "UPDATE ingredientes SET nombre = ? WHERE id = ?"
            );

            $consulta->bind_param("si", $nombre_ingrediente, $id_ingrediente);
            $consulta->execute();

            // VOLVER A ASOCIAR LOS INGREDIENTES SELECCIONADOS
            if (isset($datos['seleccionado'])) {

                $cantidad = (float) ($datos['cantidad'] ?? 0);
                $unidad = $datos['unidad'] ?? '';

                $consulta = $conexion->prepare(
                    "INSERT INTO producto_ingrediente
                    (id_productos, id_ingredientes, cantidad, unidad)
                    VALUES (?, ?, ?, ?)"
                );

                $consulta->bind_param(
                    "iids",
                    $id,
                    $id_ingrediente,
                    $cantidad,
                    $unidad
                );

                $consulta->execute();
            }
        }
    }

    header("Location: index.php");
    exit();

} else {

    // OBTENER EL ID DEL PRODUCTO

    if (isset($_GET['id_producto'])) {

        // VOLVER AL PRODUCTO QUE ESTABAS EDITANDO
        $id = (int) $_GET['id_producto'];

    } elseif (isset($_GET['id'])) {

        // EDITAR DESDE LA LISTA DE PRODUCTOS
        $id = (int) $_GET['id'];

    } elseif (isset($_GET['ingrediente_id'])) {

        // BUSCAR A QUÉ PRODUCTO PERTENECE EL INGREDIENTE
        $id_ingrediente = (int) $_GET['ingrediente_id'];

        $consulta = $conexion->prepare(
            "SELECT id_productos
             FROM producto_ingrediente
             WHERE id_ingredientes = ?
             ORDER BY id_productos
             LIMIT 1"
        );

        $consulta->bind_param("i", $id_ingrediente);
        $consulta->execute();

        $resultado = $consulta->get_result();
        $relacion = $resultado->fetch_assoc();

        if (!$relacion) {
            die("Este ingrediente todavía no está asociado a ningún producto.");
        }

        $id = (int) $relacion['id_productos'];

    } else {

        die("No se recibió el ID del producto.");
    }

    // BUSCAR LOS DATOS DEL PRODUCTO
    $consulta = $conexion->prepare(
        "SELECT * FROM productos WHERE id = ?"
    );

    $consulta->bind_param("i", $id);
    $consulta->execute();

    $resultado = $consulta->get_result();
    $producto = $resultado->fetch_assoc();

    if (!$producto) {
        die("No se encontró el producto.");
    }

    // OBTENER LAS CATEGORÍAS
    $categorias = $conexion->query(
        "SELECT * FROM categorias"
    );

    // OBTENER TODOS LOS INGREDIENTES Y SUS RELACIONES CON EL PRODUCTO
    $sql = "SELECT i.id, i.nombre,
            pi.cantidad, pi.unidad,
            pi.id_ingredientes IS NOT NULL AS seleccionado
            FROM ingredientes i
            LEFT JOIN producto_ingrediente pi
            ON i.id = pi.id_ingredientes
            AND pi.id_productos = $id";

    $ingredientes = $conexion->query($sql);

    // MOSTRAR EL FORMULARIO COMPLETO
    require_once "../vistas/editar.view.php";
}

?>
