<?php
session_start();

// Verificar si el cliente está autenticado
if (isset($_SESSION['validado']) && $_SESSION['validado'] === true) {
    echo "Cliente autenticado, ID de usuario: " . $_SESSION['id_usuario'] . "<br>";
} else {
    echo "Cliente no autenticado o no válido.<br>";
    exit;
}

require_once(__DIR__ . '/../admin/model.php');

// Crear instancia de la clase Model
$app = new Model();

// Obtener ID del usuario desde la sesión
$id_usuario = $_SESSION['id_usuario'];  // ID del usuario logueado
echo "ID de usuario desde la sesión: " . $id_usuario . "<br>";

// Obtener carrito de compras
if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
    var_dump($_SESSION['carrito']);  // Verificar los productos en el carrito
} else {
    echo "Carrito vacío.<br>";
}

$carrito = $_SESSION['carrito'];

// Conexión a la base de datos
$app->conectar();
$conn = $app->getConnection();  // Usar el método getConnection para obtener la conexión
$conn->beginTransaction();

try {
    // Obtener el ID del cliente desde la base de datos
    $sqlCliente = 'SELECT id_cliente FROM cliente WHERE id_usuario = :id_usuario';
    $stmt = $conn->prepare($sqlCliente);
    $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt->execute();
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cliente) {
        $id_cliente = $cliente['id_cliente'];
        echo "ID del cliente: " . $id_cliente . "<br>";
    } else {
        echo "No se encontró el cliente en la base de datos.<br>";
        exit;
    }

    $id_empleado = 16;  // ID del empleado, este valor puede cambiar dependiendo del contexto
    $id_sucursal = 3;  // ID de la sucursal (panadería), ajusta según tu sistema

    // Insertar una nueva transacción en la tabla 'transaccion'
    $sql = 'INSERT INTO transaccion (id_empleado, id_sucursal, fecha, id_cliente) VALUES (:id_empleado, :id_sucursal, NOW(), :id_cliente)';
    $insertar = $conn->prepare($sql);
    $insertar->bindParam(':id_empleado', $id_empleado);
    $insertar->bindParam(':id_sucursal', $id_sucursal);  // Cambié id_panaderia por id_sucursal
    $insertar->bindParam(':id_cliente', $id_cliente);
    $insertar->execute();

    // Obtener el último id_transaccion insertado
    $id_transaccion = $conn->lastInsertId();
    echo "ID de transacción: " . $id_transaccion . "<br>";

    // Insertar los productos del carrito en la tabla 'transaccion_detalle'
    foreach ($carrito as $item) {
        echo "Producto: " . $item['producto'] . " | ID Producto: " . $item['id_producto'] . " | Cantidad: " . $item['cantidad'] . "<br>";

        // Insertamos los detalles de la transacción (sin precio)
        $sqlDetalle = 'INSERT INTO transaccion_detalle (id_transaccion, id_producto, cantidad) 
                       VALUES (:id_transaccion, :id_producto, :cantidad)';
        $insertarDetalle = $conn->prepare($sqlDetalle);
        $insertarDetalle->bindParam(':id_transaccion', $id_transaccion);
        $insertarDetalle->bindParam(':id_producto', $item['id_producto']);  // ID del producto
        $insertarDetalle->bindParam(':cantidad', $item['cantidad']);  // Cantidad del producto
        $insertarDetalle->execute();
    }

    // Commit de la transacción
    $conn->commit();
    echo "Compra registrada correctamente.<br>";

    // Limpiar el carrito después de la compra
    unset($_SESSION['carrito']);

    // Redirigir al usuario a la página de agradecimiento
    header("Location: gracias_por_su_compra.php");
    exit;
} catch (Exception $e) {
    // Rollback en caso de error
    $conn->rollBack();
    echo "Error al procesar la transacción: " . $e->getMessage();
}
?>
