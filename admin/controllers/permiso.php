<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once(__DIR__ . '/../modelos/permiso.php');
$permisoModel = new Permiso();
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id = isset($_GET['id']) ? $_GET['id'] : null;

switch ($accion) {
    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            $resultado = $permisoModel->crear($datos);

            if ($resultado) {
                echo "<script>
                    alert('Permiso creado correctamente');
                    window.location.href = '/panaderia/admin/views/permiso/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al crear el permiso');</script>";
            }
        }

        include_once(__DIR__ . '/../views/permiso/form.php');
        break;

    case 'modificar':
        $info = $permisoModel->leerUno($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            $resultado = $permisoModel->modificar($datos, $id);

            if ($resultado) {
                echo "<script>
                    alert('Permiso modificado correctamente');
                    window.location.href = '/panaderia/admin/views/permiso/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al modificar el permiso');</script>";
            }
        }

        include_once(__DIR__ . '/../views/permiso/form.php');
        break;

    case 'eliminar':
        if ($id) {
            $resultado = $permisoModel->eliminar($id);

            if ($resultado) {
                header("Location: /panaderia/admin/views/permiso/index.php?mensaje=Permiso eliminado correctamente");
                exit;
            } else {
                echo "<script>alert('Error al eliminar el permiso');</script>";
            }
        }
        break;

    case 'listar':
    default:
        $permisos = $permisoModel->leer();
        include_once(__DIR__ . '/../views/permiso/index.php');
        break;
}
?>
