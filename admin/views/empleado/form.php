<?php
require_once(__DIR__ . "/../../controllers/empleado.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($_GET['id']) ? 'Modificar Empleado' : 'Nuevo Empleado'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include(__DIR__."/../../admin_header.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow-lg">
        <h4 class="text-center mb-4">
            <?php echo isset($_GET['id']) ? 'Modificar Empleado' : 'Registrar Nuevo Empleado'; ?>
        </h4>
        <form method="POST" action="empleado.php?accion=<?php echo (isset($_GET['id'])) ? 'modificar&id=' . $_GET['id'] : 'crear'; ?>">
            
            <!-- Nombre -->
            <div class="form-group mb-3">
                <label for="nombre" class="font-weight-bold">Nombre</label>
                <input type="text" maxlength="50" class="form-control text-center" id="nombre" name="datos[nombre]" 
                    value="<?php echo (isset($_GET['id'])) ? $info['nombre'] : ''; ?>" 
                    placeholder="Ingrese el nombre" required>
            </div>

            <!-- Correo -->
            <div class="form-group mb-3">
                <label for="correo" class="font-weight-bold">Correo Electrónico</label>
                <input type="email" class="form-control text-center" id="correo" name="datos[correo]" 
                    value="<?php echo isset($info['correo']) ? $info['correo'] : ''; ?>" 
                    placeholder="Ingrese el correo electrónico" required>
            </div>

            <!-- Contraseña -->
            <div class="form-group mb-4">
                <label for="contrasena" class="font-weight-bold">Contraseña</label>
                <input type="password" class="form-control text-center" id="contrasena" name="datos[contrasena]" 
                    placeholder="Ingrese contraseña " required>
            </div>

            <!-- CURP -->
            <div class="form-group mb-3">
                <label for="curp" class="font-weight-bold">CURP</label>
                <input type="text" maxlength="18" class="form-control text-center" id="curp" name="datos[curp]" 
                    value="<?php echo (isset($_GET['id'])) ? $info['curp'] : ''; ?>" 
                    placeholder="Ingrese la CURP" required>
            </div>

            <!-- RFC -->
            <div class="form-group mb-3">
                <label for="rfc" class="font-weight-bold">RFC</label>
                <input type="text" maxlength="13" class="form-control text-center" id="rfc" name="datos[rfc]" 
                    value="<?php echo (isset($_GET['id'])) ? $info['rfc'] : ''; ?>" 
                    placeholder="Ingrese el RFC" required>
            </div>

            <!-- Fecha de Nacimiento -->
            <div class="form-group mb-3">
                <label for="nacimiento" class="font-weight-bold">Fecha de Nacimiento</label>
                <input type="date" class="form-control text-center" id="nacimiento" name="datos[nacimiento]" 
                    value="<?php echo (isset($_GET['id'])) ? $info['nacimiento'] : ''; ?>" 
                    required>
            </div>

            <!-- Botones -->
            <div class="text-center">
                <button type="submit" name="enviar" class="btn btn-primary">
                    <?php echo isset($_GET['id']) ? 'Guardar Cambios' : 'Guardar Empleado'; ?>
                </button>
                <a href="/panaderia/admin/views/empleado/index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
