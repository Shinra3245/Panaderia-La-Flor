<?php
require_once(__DIR__ . '/../../controllers/transaccion.php');
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion'); 
$web = new Transaccion();
$transacciones = $web->leer(); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transacciones - Panadería La Flor</title>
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

<?php include(__DIR__ . '/../../admin_header.php'); ?>
<?php if (isset($_GET['mensaje'])): ?>
    <div class="alert alert-info text-center">
        <?php echo htmlspecialchars($_GET['mensaje']); ?>
    </div>
<?php endif; ?>

<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white text-center">
            <h2>Lista de Transacciones</h2>
        </div>
        <div class="card-body">
            <a class="btn btn-success mb-3" href="../../controllers/transaccion.php?accion=crear">+ Nueva Transacción</a>
            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Empleado</th>
                            <th>Cliente</th>
                            <th>Sucursal</th>
                            <th>Fecha</th>
                            <th>Total Productos</th>
                            <th>Total Precio</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transacciones)): ?>
                            <?php foreach ($transacciones as $transaccion): ?>
                                <tr>
                                    <td><?php echo $transaccion['id_transaccion']; ?></td>
                                    <td><?php echo $transaccion['empleado']; ?></td>
                                    <td><?php echo $transaccion['cliente'] ?? '—'; ?></td>
                                    <td><?php echo $transaccion['sucursal']; ?></td>
                                    <td><?php echo $transaccion['fecha']; ?></td>
                                    <td><?php echo $transaccion['total_productos'] ?? 0; ?></td>
                                    <td>$<?php echo number_format($transaccion['total_precio'] ?? 0, 2); ?></td>
                                    <td>
                                        <a class="btn btn-info btn-sm" href="../../controllers/transaccion.php?accion=modificar&id=<?php echo $transaccion['id_transaccion']; ?>">Ver Detalle</a>
                                        <a class="btn btn-danger btn-sm" href="../../controllers/transaccion.php?accion=eliminar&id=<?php echo $transaccion['id_transaccion']; ?>" onclick="return confirm('¿Está seguro de eliminar esta transacción?');">Eliminar</a>
                                        <a class="btn btn-primary btn-sm" href="../../reportes_pdf/r_transaccion.php?id=<?php echo $transaccion['id_transaccion']; ?>" target="_blank">Generar PDF</a>
                                        <a class="btn btn-success btn-sm" href="../../reportes_excel/r_transaccion.php?id=<?php echo $transaccion['id_transaccion']; ?>" target="_blank">Generar Excel</a>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="8" class="text-center">No hay transacciones registradas</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>
