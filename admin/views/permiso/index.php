<?php
require_once("../../controllers/permiso.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$permisos = $permisoModel->leer();
$app->checar_permiso('administracion');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Permisos - Panadería La Flor</title>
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

<?php include("../../admin_header.php"); ?>

    

    <!-- Contenido -->
    <div class="container mt-4">
        <div class="card shadow-lg">
            <div class="card-header bg-dark text-white text-center">
                <h2>Lista de Permisos</h2>
            </div>
            <div class="card-body">
                <a class="btn btn-success mb-3" href="../../controllers/permiso.php?accion=crear">+ Nuevo Permiso</a>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Permiso</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($permisos)): ?>
                                <?php foreach ($permisos as $permiso): ?>
                                    <tr>
                                        <td><?php echo $permiso['id_permiso']; ?></td>
                                        <td><?php echo $permiso['permiso']; ?></td>
                                        <td>
                                            <a class="btn btn-primary btn-sm" href="../../controllers/permiso.php?accion=modificar&id=<?php echo $permiso['id_permiso']; ?>">Modificar</a>
                                            <a class="btn btn-danger btn-sm" href="../../controllers/permiso.php?accion=eliminar&id=<?php echo $permiso['id_permiso']; ?>" 
                                               onclick="return confirm('¿Está seguro de eliminar este permiso?');">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="3" class="text-center text-muted">No hay permisos registrados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="text-center mb-4">
                        <a href="../../reportes_pdf/r_permisos.php" class="btn btn-primary btn-lg">Generar PDF de Productos</a>
                    </div>
                    <div class="text-center mb-4">
                        <a href="../../reportes_excel/r_permisos.php" class="btn btn-success btn-lg">Generar Excel de Productos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
