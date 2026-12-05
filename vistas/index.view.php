

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Delicias Esme</title>
    <link rel="stylesheet" href="../vistas/estilos.css">
</head>

<body>

    <h1>Delicias Esme</h1>
    <h2>Nuestros productos</h2>

    <a href="../controllers/crear.php">Agregar producto</a>

    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Ingredientes</th>
            <th>Acciones</th>
        </tr>

        <?php while ($producto = $productos->fetch_assoc()) { ?>
            <tr>
                <td>
                    <?php echo $producto['nombre']; ?>
                </td>

                <td>
                    $<?php echo $producto['precio']; ?>
                </td>

                <td>
                    <?php
                    $ingredientes = Producto::obtenerIngredientes($producto['id']);

                    if ($ingredientes) {
                        while ($ingrediente = $ingredientes->fetch_assoc()) {
                            echo $ingrediente['nombre'] . " - ";
                            echo $ingrediente['cantidad'] . " ";
                            echo $ingrediente['unidad'] . "<br>";
                        }
                    }
                    ?>
                </td>

                <td>
                    <a href="../controllers/editar.php?id=<?php echo $producto['id']; ?>">Editar</a>

                    <a href="../controllers/eliminar.php?id=<?php echo $producto['id']; ?>">Eliminar</a>
                </td>
            </tr>
        <?php } ?>

    </table>

</body>
</html>
