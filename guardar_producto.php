<?php
require 'conexion.php';

$nombre = $_POST['nombre'];
$precio = $_POST['precio'];
$stock = $_POST['stock'];
$usuario_id = 1; 

$sql = "INSERT INTO productos (nombre, precio, stock, usuario_id) VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if ($stmt) {

    $stmt->bind_param("sdii", $nombre, $precio, $stock, $usuario_id);

    if ($stmt->execute()) {
  
        header("Location: index.php");
        exit();
    } else {

        echo "Error al guardar el producto: " . $stmt->error;
    }


    $stmt->close();
} else {

    echo "Error al preparar la consulta: " . $conexion->error;
}


$conexion->close();
?>