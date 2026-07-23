<?php
require_once(__DIR__ . "/../modelos/categorias.php");
$categoriaModel = new Categoria();
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'listar';
$id = isset($_GET['id']) ? $_GET['id'] : null;
$alerta = [];

switch ($accion) {
    case 'crear':

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_POST['nombre'])) {
                $alerta['mensaje'] = 'El nombre de la categoría es obligatorio';
                $alerta['tipo'] = 'danger';
                include_once(__DIR__ . "/../views/categorias/form.php");
                exit;
            }

            $datos = $_POST; // Se obtiene directamente los datos de $_POST

            $resultado = $categoriaModel->crear($datos);
            if ($resultado) {
                echo "<script>
                    alert('categoria creado correctamente');
                    window.location.href = '/panaderia/admin/views/categorias/index.php';
                </script>";
                exit; 
            } else {
                echo "<script>alert('Error al crear la categoria');</script>";
            }
        }
        include_once(__DIR__ . "/../views/categorias/form.php");
        break;

    case 'modificar':
        $info = $categoriaModel->leerUno($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Depuración: Mostrar los datos recibidos
            echo '<pre>';
            print_r($_POST); // Verificar los datos
            echo '</pre>';

            // Validar que los datos no estén vacíos
            if (empty($_POST['nombre'])) {
                $alerta['mensaje'] = 'El nombre de la categoría es obligatorio';
                $alerta['tipo'] = 'danger';
                include_once(__DIR__ . "/../views/categorias/form.php");
                exit;
            }

            $datos = $_POST; // Se obtiene directamente los datos de $_POST
            $resultado = $categoriaModel->modificar($datos, $id);
            if ($resultado) {
                // Configurar el mensaje de éxito en la sesión
                $_SESSION['mensaje'] = 'Categoría modificada correctamente';
                $_SESSION['tipo'] = 'success';  // Agregar el tipo de alerta
                header("Location: index.php"); // Redirigir al index de categorías
                exit;
            } else {
                $alerta['mensaje'] = 'Error al modificar la categoría';
                $alerta['tipo'] = 'danger';
            }
        }
        include_once(__DIR__ . "/../views/categorias/form.php");
        break;

    case 'eliminar':
        if ($id) {
            $resultado = $categoriaModel->eliminar($id);
            if ($resultado) {
                // Configurar el mensaje de éxito en la sesión
                $_SESSION['mensaje'] = 'Categoría eliminada correctamente';
                $_SESSION['tipo'] = 'success';
                header("Location: ../views/categorias/index.php");
                exit;
            } else {
                header("Location: ../views/categorias/index.php?mensaje=Error al eliminar la categoría");
                exit;
            }
        }
        break;

    case 'listar':
    default:
        $categorias = $categoriaModel->leer();
        include_once(__DIR__ . "/../views/categorias/index.php");
        break;
}
?>
