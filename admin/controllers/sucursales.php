<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(__DIR__ . '/../modelos/sucursales.php');
$sucursalModel = new Sucursal();
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id_sucursal = isset($_GET['id']) ? $_GET['id'] : null;

switch ($accion) {
    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            
            // Manejo de la imagen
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

            // Crear la sucursal
            $resultado = $sucursalModel->crear($datos);

            if ($resultado) {
                echo "<script>alert('Sucursal creada correctamente');</script>";
                header("Location: /panaderia/admin/views/sucursales/index.php");
                exit;
            } else {
                echo "<script>alert('Error al crear la sucursal');</script>";
            }
        }
        include_once(__DIR__ . '/../views/sucursales/form.php');
        break;

    case 'modificar':
        $info = $sucursalModel->leerUno($id_sucursal);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];

            // Manejo de la imagen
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
                $datos['imagen'] = $info['imagen'];  // No cambiar la imagen si no se sube una nueva
            }

            // Modificar la sucursal
            $resultado = $sucursalModel->modificar($datos, $id_sucursal);

            if ($resultado) {
                echo "<script>alert('Sucursal modificada correctamente');</script>";
                header("Location: /panaderia/admin/views/sucursales/index.php");
                exit;
            } else {
                echo "<script>alert('Error al modificar la sucursal');</script>";
            }
        }

        include_once(__DIR__ . '/../views/sucursales/form.php');
        break;

    case 'eliminar':
        if ($id_sucursal) {
            $resultado = $sucursalModel->eliminar($id_sucursal);
            if ($resultado) {
                header("Location: /panaderia/admin/views/sucursales/index.php?mensaje=Sucursal eliminada correctamente");
                exit;
            } else {
                echo "<script>alert('Error al eliminar la sucursal');</script>";
            }
        }
        break;

    case 'listar':
    default:
        $sucursales = $sucursalModel->leer();
        include_once(__DIR__ . '/../views/sucursales/index.php');
        break;
}
?>
