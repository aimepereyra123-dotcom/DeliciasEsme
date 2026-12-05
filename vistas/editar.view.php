
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar</title>
    <link rel="stylesheet" href="../vistas/estilos.css">
</head>

<body>

<?php if (isset($ingrediente)) { ?>

    <h1>Editar ingrediente</h1>
    
    <form action="../controllers/editar.php" method="POST">

        <input type="hidden" name="id" value="<?php echo $ingrediente['id']; ?>">
        <input type="hidden" name="tipo" value="ingrediente">

        <label>Nombre del ingrediente:</label>

        <input type="text" name="nombre"
               value="<?php echo $ingrediente['nombre']; ?>" required>

        <br><br>

        <button type="submit">Guardar cambios</button>

    </form>

    <a href="../controllers/ingredientes.php">Volver a ingredientes</a>

<?php } else { ?>

    <h1>Editar producto</h1>
    <a href="../controllers/ingredientes.php?id_producto=<?php echo $producto['id']; ?>">
    Administrar ingredientes
</a>

    <form action="../controllers/editar.php" method="POST">

        <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>" required>

        <br><br>

        <label>Precio:</label>
        <input type="number" name="precio" value="<?php echo $producto['precio']; ?>" required>

        <br><br>

        <label>Categoría:</label>
        <select name="id_categoria" required>

            <?php while ($categoria = $categorias->fetch_assoc()) { ?>

                <option value="<?php echo $categoria['id']; ?>"
                    <?php if ($categoria['id'] == $producto['id_categoria']) echo "selected"; ?>>

                    <?php echo $categoria['nombre']; ?>

                </option>

            <?php } ?>

        </select>

        <br><br>

        <h2>Ingredientes del producto</h2>

        <?php while ($ingrediente = $ingredientes->fetch_assoc()) { ?>

            <div>

                <input type="checkbox"
                    name="ingredientes[<?php echo $ingrediente['id']; ?>][seleccionado]"
                    value="1"
                    <?php if ($ingrediente['seleccionado']) echo "checked"; ?>>

                <label>Nombre del ingrediente:</label>

                <input type="text"
                    name="ingredientes[<?php echo $ingrediente['id']; ?>][nombre]"
                    value="<?php echo $ingrediente['nombre']; ?>" required>

                <br><br>

                <label>Cantidad:</label>

                <input type="number" step="any"
                    name="ingredientes[<?php echo $ingrediente['id']; ?>][cantidad]"
                    value="<?php echo $ingrediente['cantidad'] ?? ''; ?>">

                <label>Unidad:</label>

                <input type="text"
                    name="ingredientes[<?php echo $ingrediente['id']; ?>][unidad]"
                    value="<?php echo $ingrediente['unidad'] ?? ''; ?>">

            </div>

            <br>

        <?php } ?>

        <button type="submit">Guardar cambios</button>

    </form>

    <a href="../controllers/index.php">Volver</a>

<?php } ?>

</body>
</html>
