<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once(__DIR__ . '/../modelos/empleado.php');
require_once(__DIR__ . '/../modelos/usuario.php');
$empleadoModel = new Empleado();
$usuarioModel = new Usuario();
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id = isset($_GET['id']) ? $_GET['id'] : null;
$alerta = [];
$usuarios = $usuarioModel->obtenerUsuarios();
switch ($accion) {
    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];

            $resultado = $empleadoModel->crear($datos);

            if ($resultado) {
                echo "<script>
                    alert('Empleado creado correctamente');
                    window.location.href = '/panaderia/admin/views/empleado/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al crear el empleado');</script>";
            }
        }
        include_once(__DIR__ . '/../views/empleado/form.php');
        break;

    case 'modificar':
        $info = $empleadoModel->leerUno($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];

            $resultado = $empleadoModel->modificar($datos, $id);

            if ($resultado) {
                echo "<script>
                    alert('Empleado modificado correctamente');
                    window.location.href = '/panaderia/admin/views/empleado/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al modificar el empleado');</script>";
            }
        }

        include_once(__DIR__ . '/../views/empleado/form.php');
        break;

        case 'eliminar':
    if ($id) {
        $resultado = $empleadoModel->eliminar($id);
        if ($resultado) {
            header("Location: /panaderia/admin/views/empleado/index.php?mensaje=Empleado y usuario eliminados correctamente");
            exit; 
        } else {
           
            header("Location: /panaderia/admin/views/empleado/index.php?mensaje=Error al eliminar el empleado");
            exit;
        }
    }
    break;



    case 'listar':
    default:
        $empleados = $empleadoModel->leer();
        include_once(__DIR__ . '/../views/empleado/index.php');
        break;
}
?>
