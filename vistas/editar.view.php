
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar producto</title>
    <link rel="stylesheet" href="../vistas/estilos.css">
</head>
<body>

<h1>Editar producto</h1>

<a href="../controllers/ingredientes.php?id_producto=<?php echo $producto['id']; ?>">Administrar ingredientes</a>

<form action="../controllers/editar.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $producto['nombre']; ?>" required>

    <label>Precio:</label>
    <input type="number" name="precio" value="<?php echo $producto['precio']; ?>" required>

    <label>Categoría:</label>
    <select name="id_categoria" required>
        <?php while ($categoria = $categorias->fetch_assoc()) { ?>
            <option value="<?php echo $categoria['id']; ?>"
                <?php echo ($categoria['id'] == $producto['id_categoria']) ? 'selected' : ''; ?>>
                <?php echo $categoria['nombre']; ?>
            </option>
        <?php } ?>
    </select>

    <h2>Ingredientes del producto</h2>

    <?php while ($ingrediente = $ingredientes->fetch_assoc()) { ?>
        <div>
            <input type="checkbox"
                name="ingredientes[<?php echo $ingrediente['id']; ?>][seleccionado]"
                value="1" <?php if ($ingrediente['seleccionado']) echo 'checked'; ?>>

            <input type="text"
                name="ingredientes[<?php echo $ingrediente['id']; ?>][nombre]"
                value="<?php echo $ingrediente['nombre']; ?>" required>

            <input type="number" step="any"
                name="ingredientes[<?php echo $ingrediente['id']; ?>][cantidad]"
                value="<?php echo $ingrediente['cantidad'] ?? ''; ?>">

            <input type="text"
                name="ingredientes[<?php echo $ingrediente['id']; ?>][unidad]"
                value="<?php echo $ingrediente['unidad'] ?? ''; ?>">
        </div>
    <?php } ?>

    <button type="submit">Guardar cambios</button>
</form>

<a href="../controllers/index.php">Volver</a>

</body>
</html>
