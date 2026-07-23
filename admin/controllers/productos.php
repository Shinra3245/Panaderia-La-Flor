<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once(__DIR__ . "/../modelos/productos.php");
$productoModel = new Producto();
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id = isset($_GET['id']) ? $_GET['id'] : null;
$alerta = [];

switch ($accion) {
    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $datos = $_POST['datos'];
            if (!empty($_FILES['imagen']['name'])) {
                $directorio = __DIR__ . "/../uploads/";
                if (!is_dir($directorio)) {
                    mkdir($directorio, 0777, true);
                }

                $nombreImagen = uniqid() . "_" . basename($_FILES["imagen"]["name"]);
                $archivo = $directorio . $nombreImagen;

                if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $archivo)) {
                    $datos['imagen'] = "uploads/" . $nombreImagen;
                }
            } else {
                $datos['imagen'] = "uploads/default.jpg"; 
            }
            $resultado = $productoModel->crear($datos);

            if ($resultado) {
                echo "<script>
                    alert('Producto creado correctamente');
                    window.location.href = '/panaderia/admin/views/productos/index.php';
                </script>";
                exit; 
            } else {
                echo "<script>alert('Error al crear el producto');</script>";
            }
        }
        include_once(__DIR__ . "/../views/productos/form.php");
        break;

    case 'modificar':
        $info = $productoModel->leerUno($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            if (empty($datos['id_categoria']) || !is_numeric($datos['id_categoria'])) {
                echo "<script>alert('Error: Debes seleccionar una categoría válida');</script>";
                exit;
            }
            if (!empty($_FILES['imagen']['name'])) {
                $directorio = __DIR__ . "/../uploads/";
                if (!is_dir($directorio)) {
                    mkdir($directorio, 0777, true);
                }
                $nombreImagen = uniqid() . "_" . basename($_FILES["imagen"]["name"]);
                $archivo = $directorio . $nombreImagen;
                if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $archivo)) {
                    $datos['imagen'] = "uploads/" . $nombreImagen;
                }
            } else {
                $datos['imagen'] = $info['imagen'];
            }
            $resultado = $productoModel->modificar($datos, $id);
            if ($resultado) {
                echo "<script>
                    alert('Producto modificado correctamente');
                    window.location.href = '/panaderia/admin/views/productos/index.php';
                </script>";
                exit; 
            } else {
                echo "<script>alert('Error al modificar el producto');</script>";
            }
        }
        include_once(__DIR__ . "/../views/productos/form.php");
        break;

    case 'eliminar':
        if ($id) {
            $resultado = $productoModel->eliminar($id);
            if ($resultado) {
                header("Location: /panaderia/admin/views/productos/index.php?mensaje=Producto eliminado correctamente");
                exit;
            } else {
                echo "<script>alert('Error al eliminar el producto');</script>";
            }
        }
        break;

    case 'listar':
    default:
        $productos = $productoModel->leer();
        include_once(__DIR__ . "/../views/productos/index.php");
        break;
}
?>
