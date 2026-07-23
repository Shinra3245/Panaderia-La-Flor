<?php
require_once("../../controllers/sucursales.php"); 
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
$web = new Sucursal();
$sucursales = $web->leer(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador - Panadería La Flor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <!-- Encabezado -->
<?php include("../../admin_header.php"); ?>

    <div class="container mt-4">
        <div class="card shadow-lg">
            <div class="card-header bg-dark text-white text-center">
                <h2>Lista de Sucursales</h2>
            </div>
            <div class="card-body">
                <a class="btn btn-success mb-3" href="form.php">+ Nueva Sucursal</a>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Imagen</th>
                                <th>Nombre</th>
                                <th>Dirección</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($sucursales)): ?>
                                <?php foreach ($sucursales as $sucursal): ?>
                                    <tr>
                                        <td><?php echo $sucursal['id_sucursal']; ?></td>
                                        <td>
                                            <img src="../../<?php echo $sucursal['imagen']; ?>" class="rounded img-thumbnail" width="80" height="80" alt="<?php echo $sucursal['nombre']; ?>">
                                        </td>
                                        <td><?php echo $sucursal['nombre']; ?></td>
                                        <td><?php echo $sucursal['direccion']; ?></td>
                                        <td><?php echo $sucursal['telefono']; ?></td>
                                        <td>
                                            <a class="btn btn-primary btn-sm" href="../../controllers/sucursales.php?accion=modificar&id=<?php echo $sucursal['id_sucursal']; ?>">Modificar</a>
                                            <a class="btn btn-danger btn-sm" href="../../controllers/sucursales.php?accion=eliminar&id=<?php echo $sucursal['id_sucursal']; ?>" 
                                               onclick="return confirm('¿Está seguro de eliminar esta sucursal?');">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" class="text-center">No hay sucursales registradas</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="text-center mb-4">
                        <a href="../../reportes_pdf/r_sucursales.php" class="btn btn-primary btn-lg">Generar PDF de sucursales</a>
                    </div>
                    <div class="text-center mb-4">
                        <a href="../../reportes_excel/r_sucursales.php" class="btn btn-success btn-lg">Generar Excel de sucursales</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
