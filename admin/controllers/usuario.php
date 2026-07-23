<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once(__DIR__ . '/../modelos/usuario.php');

$usuarioModel = new Usuario();
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id = isset($_GET['id']) ? $_GET['id'] : null;

switch ($accion) {
    case 'crear':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            $resultado = $usuarioModel->crear($datos);

            if ($resultado) {
                echo "<script>
                    alert('Usuario creado correctamente');
                    window.location.href = '/panaderia/admin/views/usuario/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al crear el usuario');</script>";
            }
        }

        include_once(__DIR__ . '/../views/usuario/form.php');
        break;

    case 'modificar':
        $info = $usuarioModel->leerUno($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            $resultado = $usuarioModel->modificar($datos, $id);

            if ($resultado) {
                echo "<script>
                    alert('Usuario modificado correctamente');
                    window.location.href = '/panaderia/admin/views/usuario/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al modificar el usuario');</script>";
            }
        }

        include_once(__DIR__ . '/../views/usuario/form.php');
        break;

    case 'eliminar':
        if ($id) {
            $resultado = $usuarioModel->eliminar($id);

            if ($resultado) {
                header("Location: /panaderia/admin/views/usuario/index.php?mensaje=Usuario eliminado correctamente");
                exit;
            } else {
                echo "<script>alert('Error al eliminar el usuario');</script>";
            }
        }
        break;

    case 'listar':
    default:
        $usuarios = $usuarioModel->leer();
        include_once(__DIR__ . '/../views/usuario/index.php');
        break;
}
?>
