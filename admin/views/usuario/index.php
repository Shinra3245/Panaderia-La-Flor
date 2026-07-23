<?php
require_once("../../controllers/usuario.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
// $app->checar_rol('supadmin');
$usuarios = $usuarioModel->leer();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - Panadería La Flor</title>
    <link rel="stylesheet" href="../../../css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tinos:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <!-- Encabezado -->
<?php include("../../admin_header.php"); ?>

    <!-- Contenido -->
    <div class="container mt-4">
        <div class="card shadow-lg">
            <div class="card-header bg-dark text-white text-center">
                <h2>Lista de Usuarios</h2>
            </div>
            <div class="card-body">
                <a class="btn btn-success mb-3" href="../../controllers/usuario.php?accion=crear">+ Nuevo Usuario</a>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Correo</th>
                                <th>Nombre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                       <tbody>
    <?php if (!empty($usuarios)): ?>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?php echo $usuario['id_usuario']; ?></td>
                <td><?php echo $usuario['correo']; ?></td>
                <td><?php echo $usuario['nombre']; ?></td> 
                <td>
                    <a class="btn btn-primary btn-sm" href="../../controllers/usuario.php?accion=modificar&id=<?php echo $usuario['id_usuario']; ?>">Modificar</a>
                    <a class="btn btn-danger btn-sm" href="../../controllers/usuario.php?accion=eliminar&id=<?php echo $usuario['id_usuario']; ?>" onclick="return confirm('¿Está seguro de eliminar este usuario?');">Eliminar</a>
                </td>
            </tr>
        <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">No hay usuarios registrados</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                    <div class="text-center mb-4">
                    <a href="../../reportes_pdf/r_usuarios.php" class="btn btn-primary btn-lg">Generar PDF de Usuarios</a>
                </div>
                <div class="text-center mb-4">
                        <a href="../../reportes_excel/r_usuarios.php" class="btn btn-success btn-lg">Generar Excel de Productos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
