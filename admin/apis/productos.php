<?php
header('Content-Type: application/json');

require_once(__DIR__.'/../modelos/productos.php');  

$productoModel = new Producto();  

$accion = $_SERVER['REQUEST_METHOD'];  
$response = [];  
$id = isset($_GET['id']) ? $_GET['id'] : null; 

switch ($accion) {
    case 'DELETE':
        if (!is_null($id)) {
            $cantidad = $productoModel->eliminar($id);
            if ($cantidad > 0) {
                $response['mensaje'] = 'Se ha eliminado ' . $cantidad . ' producto(s)';
            } else {
                $response['mensaje'] = 'No se pudo eliminar el producto';
            }
        } else {
            $response['mensaje'] = 'ID de producto no proporcionado';
        }
        break;

    case 'POST':
        $datos = json_decode(file_get_contents('php://input'), true); 

        if (!is_null($id)) {
            $cantidad = $productoModel->modificar($datos, $id); 
            if ($cantidad > 0) {
                $response['mensaje'] = 'Se ha modificado ' . $cantidad . ' producto(s)';
            } else {
                $response['mensaje'] = 'No se pudo modificar el producto';
            }
        } else {
            if (isset($datos['nombre']) && isset($datos['precio']) && isset($datos['id_categoria'])) {
                $cantidad = $productoModel->crear($datos);
                if ($cantidad > 0) {
                    $response['mensaje'] = 'Se ha creado ' . $cantidad . ' producto(s)';
                } else {
                    $response['mensaje'] = 'No se pudo crear el producto';
                }
            } else {
                $response['mensaje'] = 'Faltan datos requeridos para crear el producto';
            }
        }
        break;

    case 'GET':
        if (!is_null($id)) {
            $producto = $productoModel->leerUno($id); 
            if ($producto) {
                $response = $producto;  
            } else {
                $response['mensaje'] = 'Producto no encontrado';
            }
        } else {
            $productos = $productoModel->leer(); 
            $response = $productos;  
        }
        break;

    default:
        $response['mensaje'] = 'Método no soportado';
        break;
}

echo json_encode($response); 
