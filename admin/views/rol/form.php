<?php
require_once(__DIR__ . "/../../controllers/rol.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($_GET['id']) ? 'Modificar Rol' : 'Nuevo Rol'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include(__DIR__."/../../admin_header.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow-lg">
        <h4 class="text-center mb-4">
            <?php echo isset($_GET['id']) ? 'Modificar Rol' : 'Registrar Nuevo Rol'; ?>
        </h4>
        <form method="POST" action="rol.php?accion=<?php echo (isset($_GET['id'])) ? 'modificar&id=' . $_GET['id'] : 'crear'; ?>">
            
            <!-- Campo: Nombre del Rol -->
            <div class="form-group mb-4">
                <label for="rol" class="font-weight-bold">Nombre del Rol</label>
                <input type="text" maxlength="30" class="form-control text-center" id="rol" name="datos[rol]"
                    value="<?php echo isset($info['rol']) ? $info['rol'] : ''; ?>"
                    placeholder="Ingrese el nombre del rol" required>
            </div>

            <!-- Botones -->
            <div class="text-center">
                <button type="submit" name="enviar" class="btn btn-primary">
                    <?php echo isset($_GET['id']) ? 'Guardar Cambios' : 'Guardar Rol'; ?>
                </button>
                <a href="/panaderia/admin/views/rol/index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
