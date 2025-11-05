<?php
require 'conexion.php';

$id_producto = $_GET['id'];

$sql = "DELETE FROM productos WHERE id = ?";

$stmt = $conexion->prepare($sql);

if ($stmt) {

    $stmt->bind_param("i", $id_producto);

    if ($stmt->execute()) {

        header("Location: index.php");
        exit();
    } else {
        echo "Error al eliminar el producto: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Error al preparar la consulta: " . $conexion->error;
}

$conexion->close();
?>