<?php
require 'conexion.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Ventas - Estilo Steam</title>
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
                INVENTARIO DE PRODUCTOS
            </div>

            <?php

            $sql = "SELECT id, nombre, precio FROM productos ORDER BY id DESC";
            
            $resultado = $conexion->query($sql);

            if ($resultado->num_rows > 0) {
                while($producto = $resultado->fetch_assoc()) {
            ?>
                    <div class="caja-juego">
                        
                        <img src="imagenes/placeholder.jpg" alt="Imagen de <?php echo htmlspecialchars($producto['nombre']); ?>">
                        
                        <div class="titulo"><?php echo htmlspecialchars($producto['nombre']); ?></div>
                        
                        <div class="precios">

                            <span class="precio-final">$<?php echo htmlspecialchars($producto['precio']); ?></span>
                        </div>
                        <div class="acciones" style="margin-top: 10px;">
                            <a href="editar_producto.php?id=<?php echo $producto['id']; ?>" style="color: #66c0f4; text-decoration: none;">Editar</a> | 
                            <a href="eliminar_producto.php?id=<?php echo $producto['id']; ?>" style="color: #ff6b6b; text-decoration: none;" onclick="return confirm('¿Estás seguro de que quieres eliminar este producto?');">Eliminar</a>
                        </div>
                    </div>
            <?php
                } 
            } else {
                echo "<p style='text-align: center;'>No hay productos en el inventario para mostrar.</p>";
            }
            
            $conexion->close();
            ?>
        </div> 
    </div> 

</body>
</html>