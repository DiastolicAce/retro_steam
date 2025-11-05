<?php
require 'conexion.php';

$id_producto = $_POST['id'];
$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];

$sql = "UPDATE productos SET nombre = ?, precio = ?, stock = ? WHERE id = ?";

$stmt = $conexion->prepare($sql);

if ($stmt) {

    $stmt->bind_param("sdii", $nombre, $precio, $stock, $id_producto);


    if ($stmt->execute()) {

        header("Location: index.php");
        exit();
    } else {
        echo "Error al actualizar el producto: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Error al preparar la consulta: " . $conexion->error;
}

$conexion->close();
?>