<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(__DIR__ . '/../modelos/rol.php');

$rolModel = new Rol();
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id = isset($_GET['id']) ? $_GET['id'] : null;

switch ($accion) {
    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            $resultado = $rolModel->crear($datos);

            if ($resultado) {
                echo "<script>
                    alert('Rol creado correctamente');
                    window.location.href = '/panaderia/admin/views/rol/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al crear el rol');</script>";
            }
        }
        include_once(__DIR__ . '/../views/rol/form.php');
        break;

    case 'modificar':
        $info = $rolModel->leerUno($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            $resultado = $rolModel->modificar($datos, $id);

            if ($resultado) {
                echo "<script>
                    alert('Rol modificado correctamente');
                    window.location.href = '/panaderia/admin/views/rol/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al modificar el rol');</script>";
            }
        }

        include_once(__DIR__ . '/../views/rol/form.php');
        break;

    case 'eliminar':
        if ($id) {
            $resultado = $rolModel->eliminar($id);
            if ($resultado) {
                header("Location: /panaderia/admin/views/rol/index.php?mensaje=Rol eliminado correctamente");
                exit;
            } else {
                echo "<script>alert('Error al eliminar el rol');</script>";
            }
        }
        break;

    case 'listar':
    default:
        $roles = $rolModel->leer();
        include_once(__DIR__ . '/../views/rol/index.php');
        break;
}
?>
