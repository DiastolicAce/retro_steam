<?php
require 'conexion.php';

$id_producto = $_GET['id'];

$sql = "SELECT id, nombre, precio, stock FROM productos WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$resultado = $stmt->get_result();
$producto = $resultado->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Editar Producto</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div id="contenedor-principal">
        <div id="header">
            <img src="https://community.akamai.steamstatic.com/public/shared/images/header/globalheader_logo.png?t=962016" alt="Logo Steam">
        </div>

        <div id="contenido">
            <div class="seccion-titulo">
                EDITAR PRODUCTO
            </div>

            <form action="actualizar_producto.php" method="POST" style="padding: 20px;">
                
                <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">

                <p>
                    <label for="nombre">Nombre del Producto:</label><br>
                    
                    <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label for="precio">Precio:</label><br>
                    <input type="number" id="precio" name="precio" step="0.01" value="<?php echo htmlspecialchars($producto['precio']); ?>" required style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label for="stock">Stock (Cantidad disponible):</label><br>
                    <input type="number" id="stock" name="stock" value="<?php echo htmlspecialchars($producto['stock']); ?>" required style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <input type="submit" value="Actualizar Producto" style="padding: 10px 20px; background-color: #5E665B; color: white; border: none; cursor: pointer;">
                </p>

            </form>
            
            <a href="index.php" style="display: block; text-align: center; margin-top: 20px;">Cancelar y Volver al Inventario</a>

        </div>
    </div>

</body>
</html>