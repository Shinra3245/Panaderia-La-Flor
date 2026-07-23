<?php
require_once(__DIR__ . '/../modelos/permiso_rol.php');
require_once(__DIR__ . '/../modelos/permiso.php'); 
require_once(__DIR__ . '/../modelos/rol.php');

$permisoModel = new Permiso();
$rolModel = new Rol();
$permisoRolModel = new PermisoRol();

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id_permiso = isset($_GET['id_permiso']) ? $_GET['id_permiso'] : null;
$id_rol = isset($_GET['id_rol']) ? $_GET['id_rol'] : null;

$alerta = [];

// Obtener los permisos y roles para mostrarlos en el formulario
$permisos = $permisoModel->leer();  
$roles = $rolModel->leer();  

switch ($accion) {
    case 'crear':
        // Si el formulario se envía por POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];

            // Crear la relación entre permiso y rol en la tabla permiso_rol
            $resultado = $permisoRolModel->crear($datos);

            if ($resultado) {
                echo "<script>
                    alert('Relación Permiso-Rol creada correctamente');
                    window.location.href = '/panaderia/admin/views/permiso_rol/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al crear la relación Permiso-Rol');</script>";
            }
        }

        // Pasar los permisos y roles al formulario para mostrarlos en los select
        include_once(__DIR__ . '/../views/permiso_rol/form.php');
        break;

    case 'modificar':
        // Obtener la relación existente para mostrarla en el formulario
        if ($id_permiso && $id_rol) {
            $info = $permisoRolModel->leerUno($id_permiso, $id_rol); 
            var_dump($info);  // Depurar para ver los datos obtenidos
        }

        // Si el formulario se envía por POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];

            // Modificar la relación permiso-rol
            $resultado = $permisoRolModel->modificar($datos, $id_permiso, $id_rol);

            if ($resultado) {
                echo "<script>
                    alert('Relación Permiso-Rol modificada correctamente');
                    window.location.href = '/panaderia/admin/views/permiso_rol/index.php';
                </script>";
                exit;
            } else {
                echo "<script>alert('Error al modificar la relación Permiso-Rol');</script>";
            }
        }

        // Pasar los permisos y roles al formulario para mostrarlos en los select
        include_once(__DIR__ . '/../views/permiso_rol/form.php');
        break;

    case 'eliminar':
        // Eliminar una relación permiso-rol
        if ($id_permiso && $id_rol) {
            $resultado = $permisoRolModel->eliminar($id_permiso, $id_rol);

            if ($resultado) {
                header("Location: /panaderia/admin/views/permiso_rol/index.php?mensaje=Relación eliminada correctamente");
                exit;
            } else {
                echo "<script>alert('Error al eliminar la relación Permiso-Rol');</script>";
            }
        }
        break;

    case 'listar':
    default:
        // Listar todas las relaciones permiso-rol
        $permisos_roles = $permisoRolModel->leer();
        include_once(__DIR__ . '/../views/permiso_rol/index.php');
        break;
}
?>
