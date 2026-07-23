<?php
require_once("../../modelos/usuario_rol.php");
require_once("../../modelos/usuario.php");
require_once("../../modelos/rol.php");

$usuarioRolModel = new UsuarioRol();
$usuarioModel = new Usuario();
$rolModel = new Rol();

$id_usuario = isset($_GET['id_usuario']) ? $_GET['id_usuario'] : null;
$id_rol = isset($_GET['id_rol']) ? $_GET['id_rol'] : null;
$info = ($id_usuario && $id_rol) ? $usuarioRolModel->leerUno($id_usuario, $id_rol) : null;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['enviar'])) {
    $datos = [
        'id_usuario' => $_POST['id_usuario'],
        'id_rol' => $_POST['id_rol']
    ];

    if ($id_usuario && $id_rol) {
        $resultado = $usuarioRolModel->modificar($datos, $id_usuario, $id_rol);
    } else {
        $resultado = $usuarioRolModel->crear($datos);
    }

    if ($resultado) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Error al guardar la relación');</script>";
    }
}
require_once(__DIR__ . "/../../controllers/usuario_rol.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id_usuario && $id_rol ? "Modificar Relación" : "Nueva Relación"; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include(__DIR__."/../../admin_header.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow-lg">
        <h4 class="text-center"><?php echo $id_usuario && $id_rol ? "Modificar Relación Usuario-Rol" : "Agregar Nueva Relación Usuario-Rol"; ?></h4>
        <form method="POST">
            <div class="form-group">
                <label for="id_usuario" class="font-weight-bold">Usuario</label>
                <select class="form-control" id="id_usuario" name="id_usuario" required>
                    <option value="">Seleccionar Usuario</option>
                    <?php foreach ($usuarioModel->leer() as $usuario): ?>
                        <option value="<?php echo $usuario['id_usuario']; ?>" <?php echo ($info['id_usuario'] ?? '') == $usuario['id_usuario'] ? 'selected' : ''; ?>>
                            <?php echo $usuario['nombre']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group mt-3">
                <label for="id_rol" class="font-weight-bold">Rol</label>
                <select class="form-control" id="id_rol" name="id_rol" required>
                    <option value="">Seleccionar Rol</option>
                    <?php foreach ($rolModel->leer() as $rol): ?>
                        <option value="<?php echo $rol['id_rol']; ?>" <?php echo ($info['id_rol'] ?? '') == $rol['id_rol'] ? 'selected' : ''; ?>>
                            <?php echo $rol['rol']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="text-center mt-3">
                <button type="submit" name="enviar" class="btn btn-primary">
                    <?php echo $id_usuario && $id_rol ? "Modificar" : "Guardar"; ?>
                </button>
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
