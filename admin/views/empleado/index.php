<?php
require_once("../../controllers/empleado.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion'); 
$web = new Empleado();
$empleados = $web->leer(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados - Panadería La Flor</title>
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

<?php if (isset($_GET['mensaje'])): ?>
    <div class="alert alert-info text-center">
        <?php echo htmlspecialchars($_GET['mensaje']); ?>
    </div>
<?php endif; ?>

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white text-center">
            <h2>Lista de Empleados</h2>
        </div>
        <div class="card-body">
            <a class="btn btn-success mb-3" href="../../controllers/empleado.php?accion=crear">+ Nuevo Empleado</a>
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Nombre</th>
                            <th>RFC</th>
                            <th>CURP</th>
                            <th>Correo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($empleados)): ?>
                            <?php foreach ($empleados as $empleado): ?>
                                <tr>
                                    <td><?php echo $empleado['id_empleado']; ?></td>
                                    <td><?php echo $empleado['nombre']; ?></td>
                                    <td><?php echo $empleado['rfc']; ?></td>
                                    <td><?php echo $empleado['curp']; ?></td>
                                    <td><?php echo $empleado['correo']; ?></td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="../../controllers/empleado.php?accion=modificar&id=<?php echo $empleado['id_empleado']; ?>">Modificar</a>
                                        <a class="btn btn-danger btn-sm" href="../../controllers/empleado.php?accion=eliminar&id=<?php echo $empleado['id_empleado']; ?>" onclick="return confirm('¿Está seguro de eliminar este empleado?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center">No hay empleados registrados</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="text-center mb-4">
                    <a href="../../reportes_pdf/r_empleados.php" class="btn btn-primary btn-lg">Generar PDF de Productos</a>
                </div>
                <div class="text-center mb-4">
                    <a href="../../reportes_excel/r_empleados.php" class="btn btn-success btn-lg">Generar Excel de Productos</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
