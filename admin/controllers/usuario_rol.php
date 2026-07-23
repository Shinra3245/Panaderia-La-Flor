<?php
require_once(__DIR__ . "/../modelos/usuario_rol.php");
require_once(__DIR__ . "/../modelos/usuario.php");
require_once(__DIR__ . "/../modelos/rol.php");

$usuarioRolModel = new UsuarioRol();
$usuarioModel = new Usuario();
$rolModel = new Rol();

$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id_usuario = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : null;
$id_rol = isset($_GET['id_rol']) ? $_GET['id_rol'] : null;
$alerta = [];

switch ($accion) {
    case 'crear':
        $usuarios = $usuarioModel->leer();  // Obtener la lista de usuarios
        $roles = $rolModel->leer();  // Obtener la lista de roles
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            $resultado = $usuarioRolModel->crear($datos);  // Crear la relación usuario-rol
            if ($resultado) {
                header("Location: index.php?mensaje=Relación Usuario-Rol creada correctamente");
                exit;
            } else {
                $alerta['mensaje'] = 'Error al crear la relación';
                $alerta['tipo'] = 'danger';
            }
        }
        include_once(__DIR__ . "/../views/usuario_rol/form.php");
        break;

    case 'modificar':
        $usuarios = $usuarioModel->leer();  // Obtener la lista de usuarios
        $roles = $rolModel->leer();  // Obtener la lista de roles
        $info = $usuarioRolModel->leerUno($id_usuario, $id_rol);  // Obtener la relación usuario-rol actual
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $datos = $_POST['datos'];
            $resultado = $usuarioRolModel->modificar($datos, $id_usuario, $id_rol);  // Modificar la relación
            if ($resultado) {
                header("Location: index.php?mensaje=Relación Usuario-Rol modificada correctamente");
                exit;
            } else {
                $alerta['mensaje'] = 'Error al modificar la relación';
                $alerta['tipo'] = 'danger';
            }
        }
        include_once(__DIR__ . "/../views/usuario_rol/form.php");
        break;

    case 'eliminar':
    if ($id_usuario && $id_rol) {
        $resultado = $usuarioRolModel->eliminar($id_usuario, $id_rol);  // Eliminar la relación usuario-rol
        if ($resultado) {

            header("Location: /panaderia/admin/views/usuario_rol/index.php?mensaje=Relación Usuario-Rol eliminada correctamente");
            exit; 
        } else {
            header("Location: /panaderia/admin/views/usuario_rol/index.php?mensaje=Error al eliminar la relación");
            exit; // Detener la ejecución después de la redirección
        }
    }
    break;


    case 'listar':
    default:
        $usuarios_roles = $usuarioRolModel->leer();  // Obtener todas las relaciones
        include_once(__DIR__ . "/../views/usuario_rol/index.php");
        break;
}
?>
