<?php
require_once("../../modelos/usuario_rol.php");
require_once(__DIR__ . '../../../model.php');

$app = new Model();
$app->checar_permiso('administracion');
$usuarioRolModel = new UsuarioRol();
$usuarios_roles = $usuarioRolModel->leer();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración - Panadería La Flor</title>
</head>
<body>
<?php include("../../admin_header.php"); ?>
<?php if (isset($_GET['mensaje'])): ?>
    <div class="alert alert-info text-center">
        <?php echo htmlspecialchars($_GET['mensaje']); ?>
    </div>
<?php endif; ?>

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white text-center">
            <h2>Lista de Relaciones Usuario-Rol</h2>
        </div>
        <div class="card-body">
            <a class="btn btn-success mb-3" href="form.php">Nueva Relación Usuario-Rol</a>

            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID Usuario</th>
                            <th>Usuario</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($usuarios_roles)): ?>
                            <?php foreach ($usuarios_roles as $usuario_rol): ?>
                                <tr>
                                    <td><?php echo $usuario_rol['id_usuario']; ?></td>
                                    <td><?php echo $usuario_rol['usuario']; ?></td> <!-- ahora muestra el nombre -->
                                    <td><?php echo $usuario_rol['rol']; ?></td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="form.php?id_usuario=<?php echo $usuario_rol['id_usuario']; ?>&id_rol=<?php echo $usuario_rol['id_rol']; ?>">Modificar</a>
                                        <a class="btn btn-danger btn-sm" href="../../controllers/usuario_rol.php?accion=eliminar&id_usuario=<?php echo $usuario_rol['id_usuario']; ?>&id_rol=<?php echo $usuario_rol['id_rol']; ?>" 
                                            onclick="return confirm('¿Está seguro de eliminar esta relación?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">No hay relaciones de usuario-rol registradas</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="text-center mb-4">
                    <a href="../../reportes_pdf/r_usuario_rol.php" class="btn btn-primary btn-lg">Generar PDF de Relaciones</a>
                </div>
                <div class="text-center mb-4">
                    <a href="../../reportes_excel/r_usuario_rol.php" class="btn btn-success btn-lg">Generar Excel de Relaciones</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
