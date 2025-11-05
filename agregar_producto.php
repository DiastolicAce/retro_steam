<!DOCTYPE html>
<html>
<head>
    <title>Añadir Nuevo Producto</title>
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
                AÑADIR NUEVO PRODUCTO AL INVENTARIO
            </div>

            <form action="guardar_producto.php" method="POST" style="padding: 20px;">
                
                <p>
                    <label for="nombre">Nombre del Producto:</label><br>
                    <input type="text" id="nombre" name="nombre" required style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label for="precio">Precio:</label><br>
                    <input type="number" id="precio" name="precio" step="0.01" required style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <label for="stock">Stock (Cantidad disponible):</label><br>
                    <input type="number" id="stock" name="stock" required style="width: 100%; padding: 8px;">
                </p>

                <p>
                    <input type="submit" value="Guardar Producto" style="padding: 10px 20px; background-color: #5E665B; color: white; border: none; cursor: pointer;">
                </p>

            </form>
            
            <a href="index.php" style="display: block; text-align: center; margin-top: 20px;">Volver al Inventario</a>

        </div>
    </div>

</body>
</html>