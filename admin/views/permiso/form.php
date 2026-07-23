<?php
require_once(__DIR__ . "/../../controllers/permiso.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($_GET['id']) ? 'Modificar Permiso' : 'Nuevo Permiso'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include(__DIR__."/../../admin_header.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow-lg">
        <h4 class="text-center mb-4">
            <?php echo isset($_GET['id']) ? 'Modificar Permiso' : 'Registrar Nuevo Permiso'; ?>
        </h4>
        <form method="POST" action="permiso.php?accion=<?php echo (isset($_GET['id'])) ? 'modificar&id=' . $_GET['id'] : 'crear'; ?>">
            
            <!-- Campo: Nombre del Permiso -->
            <div class="form-group mb-4">
                <label for="permiso" class="font-weight-bold">Nombre del Permiso</label>
                <input type="text" maxlength="30" class="form-control text-center" id="permiso" name="datos[permiso]"
                    value="<?php echo isset($info['permiso']) ? $info['permiso'] : ''; ?>"
                    placeholder="Ingrese el nombre del permiso" required>
            </div>

            <!-- Botones -->
            <div class="text-center">
                <button type="submit" name="enviar" class="btn btn-primary">
                    <?php echo isset($_GET['id']) ? 'Guardar Cambios' : 'Guardar Permiso'; ?>
                </button>
                <a href="/panaderia/admin/views/permiso/index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
