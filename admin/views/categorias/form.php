<?php

require_once(__DIR__ . "/../../modelos/categorias.php");
$categoriaModel = new Categoria();
$id = isset($_GET['id']) ? $_GET['id'] : null;
$info = $id ? $categoriaModel->leerUno($id) : null;
$alerta = [];

// Depuración: mostrar los datos recibidos del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviar'])) {
    // Mostrar los datos recibidos por POST para depuración
    echo '<pre>';
    print_r($_POST);
    echo '</pre>';

    $datos = [
        'nombre' => $_POST['nombre'],
        'descripcion' => $_POST['descripcion']
    ];

    if (empty($datos['nombre'])) {
        $alerta['mensaje'] = 'El nombre de la categoría es obligatorio';
        $alerta['tipo'] = 'danger';
        include_once(__DIR__ . "/../views/categorias/form.php");
        exit;
    }

    if ($id) {

        echo 'ID de categoría para modificar: ' . $id;
        $resultado = $categoriaModel->modificar($datos, $id);
    } else {
        $resultado = $categoriaModel->crear($datos);
    }

    // Verificar si la inserción o modificación fue exitosa
    if ($resultado) {
        header("Location: index.php");
        exit;
    } else {
        $alerta['mensaje'] = 'Error al guardar la categoría';
        $alerta['tipo'] = 'danger';
    }
}

require_once(__DIR__ . "/../../controllers/categorias.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? "Modificar Categoría" : "Nueva Categoría"; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body>
    <?php include(__DIR__ . "/../../admin_header.php"); ?>
    <div class="container mt-4">
        <div class="card p-4 shadow-lg">
            <h4 class="text-center"><?php echo $id ? "Modificar Categoría" : "Agregar Nueva Categoría"; ?></h4>
            <form method="POST">
                <div class="form-group">
                    <label for="nombre" class="font-weight-bold">Nombre de la Categoría</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?php echo $info['nombre'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="descripcion" class="font-weight-bold">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3" 
                        required><?php echo $info['descripcion'] ?? ''; ?></textarea>
                </div>

                <div class="text-center mt-3">
                    <button type="submit" name="enviar" class="btn btn-primary">
                        <?php echo $id ? "Modificar" : "Guardar"; ?>
                    </button>
                    <a href="index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
