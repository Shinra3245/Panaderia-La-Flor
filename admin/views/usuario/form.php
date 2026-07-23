<?php
require_once(__DIR__ . "/../../controllers/usuario.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($_GET['id']) ? 'Modificar Usuario' : 'Nuevo Usuario'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include(__DIR__."/../../admin_header.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow-lg">
        <h4 class="text-center mb-4">
            <?php echo isset($_GET['id']) ? 'Modificar Usuario' : 'Registrar Nuevo Usuario'; ?>
        </h4>
        <form method="POST" action="usuario.php?accion=<?php echo (isset($_GET['id'])) ? 'modificar&id=' . $_GET['id'] : 'crear'; ?>">
            
            <!-- Campo Nombre (nuevo) -->
            <div class="form-group mb-3">
                <label for="nombre" class="font-weight-bold">Nombre</label>
                <input type="text" maxlength="100" class="form-control text-center" id="nombre" name="datos[nombre]"
                    value="<?php echo isset($info['nombre']) ? $info['nombre'] : ''; ?>"
                    placeholder="Ingrese el nombre completo" required>
            </div>

            <!-- Correo -->
            <div class="form-group mb-3">
                <label for="correo" class="font-weight-bold">Correo Electrónico</label>
                <input type="email" maxlength="50" class="form-control text-center" id="correo" name="datos[correo]"
                    value="<?php echo isset($info['correo']) ? $info['correo'] : ''; ?>"
                    placeholder="Ingrese el correo electrónico" required>
            </div>

            <!-- Contraseña -->
            <div class="form-group mb-4">
                <label for="contraseya" class="font-weight-bold">Contraseña</label>
                <input type="password" maxlength="30" class="form-control text-center" id="contraseya" name="datos[contrasena]"
                    placeholder="Ingrese la contraseña" <?php echo isset($_GET['id']) ? '' : 'required'; ?>>
            </div>

            <!-- Botones -->
            <div class="text-center">
                <button type="submit" name="enviar" class="btn btn-primary">
                    <?php echo isset($_GET['id']) ? 'Guardar Cambios' : 'Guardar Usuario'; ?>
                </button>
                <a href="/panaderia/admin/views/usuario/index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
