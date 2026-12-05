
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Agregar producto</title>
    <link rel="stylesheet" href="../vistas/estilos.css">
</head>

<body>

    <h1>Agregar producto</h1>

    <a href="../controllers/ingredientes.php">Administrar ingredientes</a>

    <form action="../controllers/guardar.php" method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>

        <br><br>

        <label>Precio:</label>
        <input type="number" name="precio" required>

        <br><br>

        <label>Categoría:</label>
        <select name="id_categoria" required>
            <?php while ($categoria = $categorias->fetch_assoc()) { ?>
                <option value="<?php echo $categoria['id']; ?>">
                    <?php echo $categoria['nombre']; ?>
                </option>
            <?php } ?>
        </select>

        <br><br>

        <h2>Ingredientes del producto</h2>

        <?php while ($ingrediente = $ingredientes->fetch_assoc()) { ?>

            <p>
                <input type="checkbox"
                       name="ingredientes[<?php echo $ingrediente['id']; ?>][seleccionado]"
                       value="1">

                <?php echo $ingrediente['nombre']; ?>

                <input type="number"
                       name="ingredientes[<?php echo $ingrediente['id']; ?>][cantidad]"
                       placeholder="Cantidad"
                       min="1">

                <input type="text"
                       name="ingredientes[<?php echo $ingrediente['id']; ?>][unidad]"
                       placeholder="Unidad">
            </p>

        <?php } ?>

        <br>

        <button type="submit">Guardar producto</button>

    </form>

    <a href="../controllers/index.php">Volver</a>

</body>
</html>
