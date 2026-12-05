

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingredientes - Delicias Esme</title>
    <link rel="stylesheet" href="../vistas/estilos.css">
</head>
<body>

    <h1>Delicias Esme</h1>
    <h2>Administrar ingredientes</h2>

    <form action="ingredientes.php" method="POST">

        <?php if ($id_producto) { ?>
            <input type="hidden" name="id_producto"
                   value="<?php echo $id_producto; ?>">
        <?php } ?>

        <label>Nombre del ingrediente:</label>
        <input type="text" name="nombre" required>

        <button type="submit">Agregar ingrediente</button>

    </form>

    <h2>Lista de ingredientes</h2>

    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>

        <?php while ($ingrediente = $ingredientes->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $ingrediente['nombre']; ?></td>

                <td>

                    <?php if ($id_producto) { ?>

                        <a href="../controllers/editar.php?id=<?php echo $id_producto; ?>">
                            Editar
                        </a>

                    <?php } else { ?>

                        <a href="../controllers/editar.php?ingrediente_id=<?php echo $ingrediente['id']; ?>">
                            Editar
                        </a>

                    <?php } ?>

                    <a href="ingredientes.php?eliminar=<?php echo $ingrediente['id']; ?><?php if ($id_producto) echo '&id_producto=' . $id_producto; ?>"
                       onclick="return confirm('¿Seguro que querés eliminar este ingrediente?')">
                        Eliminar
                    </a>

                </td>
            </tr>
        <?php } ?>

    </table>

    <?php if ($id_producto) { ?>
        <a href="../controllers/editar.php?id=<?php echo $id_producto; ?>">
            Volver a editar producto
        </a>
    <?php } else { ?>
        <a href="index.php">Volver a productos</a>
    <?php } ?>

</body>
</html>
