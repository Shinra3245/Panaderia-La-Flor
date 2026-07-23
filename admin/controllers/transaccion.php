<?php
require_once(__DIR__ . '/../modelos/transaccion.php');
require_once (__DIR__ . '/../modelos/productos.php');

$producto = new Producto();
$productos = $producto->leer(); 
$web = new Transaccion();
$accion = $_GET['accion'] ?? null;
$id = $_GET['id'] ?? null;
$alerta = [];

switch ($accion) {
    
    case 'crear':
        $empleados = $web->leerEmpleados();
        $sucursales = $web->leerSucursales(); 
        $clientes = $web->leerClientes();

        if (isset($_POST['enviar'])) {
            $datos = $_POST['datos'];
            $id_transaccion = $web->crear($datos);

            if ($id_transaccion) {
                if (isset($_POST['productos']) && is_array($_POST['productos'])) {
                    foreach ($_POST['productos'] as $detalle) {
                        $id_producto = $detalle['id'];
                        $cantidad = $detalle['cantidad'];
                        $id_cliente = $datos['id_cliente'];
                        $web->insertarDetalle($id_transaccion, $id_producto, $cantidad);
                    }
                }

                header("Location: transaccion.php?accion=modificar&id=$id_transaccion");
                exit;
            } else {
                $alerta['mensaje'] = 'Ocurrió un error al crear la transacción';
                $alerta['tipo'] = 'danger';
                $web->alerta($alerta);
                include_once(__DIR__.'/../views/transaccion/form.php');
            }
        } else {
            include_once(__DIR__.'/../views/transaccion/form.php');
        }
        break;

    case 'modificar':
        $info = $web->leerUno($id);
        $empleados = $web->leerEmpleados();
        $sucursales = $web->leerSucursales();
        $clientes = $web->leerClientes();
        $detalles = $web->leerDetalleTransaccion($id);
        $productos = $web->leerProductos(); 

        if (isset($_POST['enviar'])) {
            $datos = $_POST['datos'];
            $resultado = $web->modificar($datos, $id);

            if ($resultado) {
                $alerta['mensaje'] = 'Transacción modificada correctamente';
                $alerta['tipo'] = 'success';
                $transacciones = $web->leer();
                $web->alerta($alerta);
                require_once(__DIR__ . '/views/transaccion/index.php');
            } else {
                $alerta['mensaje'] = 'No se pudo modificar la transacción';
                $alerta['tipo'] = 'danger';
                $web->alerta($alerta);
                include_once(__DIR__ . '/../views/transaccion/form.php');
            }
        } else {
            include_once(__DIR__ . '/../views/transaccion/form.php');
        }
        break;

    case 'eliminar':
        $resultado = $web->eliminar($id);
        if ($resultado) {
            $alerta['mensaje'] = 'Transacción eliminada correctamente';
            $alerta['tipo'] = 'success';
        } else {
            $alerta['mensaje'] = 'No se pudo eliminar la transacción';
            $alerta['tipo'] = 'danger';
        }
        $web->alerta($alerta);
        $transacciones = $web->leer();
        require_once(__DIR__ . '../../views/transaccion/index.php');
        break;

    case 'leer':
    default:
        $transacciones = $web->leer();
        require_once(__DIR__ . '/../views/transaccion/index.php');
}
