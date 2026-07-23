<?php
require_once(__DIR__ . "/../../controllers/permiso_rol.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($_GET['id_permiso']) && isset($_GET['id_rol']) ? 'Modificar Relación Permiso-Rol' : 'Nueva Relación Permiso-Rol'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include(__DIR__."/../../admin_header.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow-lg">
        <h4 class="text-center mb-4">
            <?php echo isset($_GET['id_permiso']) && isset($_GET['id_rol']) ? 'Modificar Relación Permiso-Rol' : 'Registrar Nueva Relación Permiso-Rol'; ?>
        </h4>

        <form method="POST" action="permiso_rol.php?accion=<?php echo (isset($_GET['id_permiso']) && isset($_GET['id_rol'])) ? 'modificar&id_permiso=' . $_GET['id_permiso'] . '&id_rol=' . $_GET['id_rol'] : 'crear'; ?>">

            <!-- Campo: Permiso -->
            <div class="form-group mb-4">
                <label for="id_permiso" class="font-weight-bold">Seleccionar Permiso</label>
                <select class="form-control" id="id_permiso" name="datos[id_permiso]" required>
                    <option value="">Seleccione un Permiso</option>
                    <?php foreach ($permisos as $permiso): ?>
                        <option value="<?php echo $permiso['id_permiso']; ?>" 
                            <?php echo (isset($info['id_permiso']) && $info['id_permiso'] == $permiso['id_permiso']) ? 'selected' : ''; ?>>
                            <?php echo $permiso['permiso']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Campo: Rol -->
            <div class="form-group mb-4">
                <label for="id_rol" class="font-weight-bold">Seleccionar Rol</label>
                <select class="form-control" id="id_rol" name="datos[id_rol]" required>
                    <option value="">Seleccione un Rol</option>
                    <?php foreach ($roles as $rol): ?>
                        <option value="<?php echo $rol['id_rol']; ?>" 
                            <?php echo (isset($info['id_rol']) && $info['id_rol'] == $rol['id_rol']) ? 'selected' : ''; ?>>
                            <?php echo $rol['rol']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Botones -->
            <div class="text-center">
                <button type="submit" name="enviar" class="btn btn-primary">
                    <?php echo isset($_GET['id_permiso']) && isset($_GET['id_rol']) ? 'Guardar Cambios' : 'Guardar Relación'; ?>
                </button>
                <a href="/panaderia/admin/views/permiso_rol/index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>

    </div>
</div>
</body>
</html>
