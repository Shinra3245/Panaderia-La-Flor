<?php
require_once(__DIR__ . '/../modelos/transaccion.php');
require_once (__DIR__ . '/../modelos/productos.php');

$conexion = new Model();  
$conexion->conectar();   
$conn = $conexion->getConnection();  
$accion = $_GET['accion'] ?? null;  
$id_transaccion = $_GET['id_transaccion'] ?? null;  

switch ($accion) {
    case 'eliminar':
        $id_producto = $_GET['id_producto'] ?? null;
        if ($id_transaccion && $id_producto) {
            $sql = "DELETE FROM transaccion_detalle 
                    WHERE id_transaccion = :id_transaccion AND id_producto = :id_producto";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id_transaccion', $id_transaccion, PDO::PARAM_INT);
            $stmt->bindParam(':id_producto', $id_producto, PDO::PARAM_INT);
            $stmt->execute(); 
        }
        break;

    case 'agregar':
    $id_producto = $_POST['productos'][0]['id'] ?? null;
    $cantidad = $_POST['productos'][0]['cantidad'] ?? null;
    if ($id_transaccion && $id_producto && $cantidad > 0) {
        $sql = "INSERT INTO transaccion_detalle (id_transaccion, id_producto, cantidad) 
                VALUES (:id_transaccion, :id_producto, :cantidad)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id_transaccion', $id_transaccion, PDO::PARAM_INT);
        $stmt->bindParam(':id_producto', $id_producto, PDO::PARAM_INT);
        $stmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
        $stmt->execute();
    } else {
        echo "Datos incorrectos para agregar el producto.";
    }
break;

}

header("Location: transaccion.php?accion=modificar&id=$id_transaccion");
exit;
?>
