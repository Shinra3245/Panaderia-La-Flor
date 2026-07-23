<?php
require_once("../../controllers/productos.php"); 
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
$app->checar_rol(['supadmin', 'panadero']);  
$web = new Producto();
$productos = $web->leer(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>administrador-panaderia la flor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.0/dist/JsBarcode.all.min.js"></script>
</head>
<body>
    <!-- Encabezado -->
<?php include("../../admin_header.php"); ?>

    <div class="container mt-4">
        <div class="card shadow-lg">
            <div class="card-header bg-dark text-white text-center">
                <h2>Lista de Productos</h2>
            </div>
            <div class="card-body">
                <a class="btn btn-success mb-3" href="../../controllers/productos.php?accion=crear">+ Nuevo Producto</a> <!-- Enlace al formulario de creación -->
                <div class="table-responsive">
                    <table class="table table-hover table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Imagen</th>
                                <th>Producto</th>
                                <th>Descripción</th>
                                <th>Precio</th>
                                <th>Categoría</th> 
                                <th>Código de Barras</th> 
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($productos)): ?>
                                <?php foreach ($productos as $producto): ?>
                                    <tr>
                                        <td><?php echo $producto['id_producto']; ?></td>
                                        <td>
                                            <img src="../../<?php echo $producto['imagen']; ?>" class="rounded img-thumbnail" width="80" height="80" alt="<?php echo $producto['nombre']; ?>">
                                        </td>
                                        <td><?php echo $producto['nombre']; ?></td>
                                        <td><?php echo $producto['descripcion']; ?></td>
                                        <td><strong>$<?php echo number_format($producto['precio'], 2); ?></strong></td>
                                        <td><?php echo $producto['categoria'] ?? 'Sin categoría'; ?></td> 
                                        <td><svg id="barcode-<?php echo $producto['id_producto']; ?>"></svg></td>
                                        <td>
                                            <a class="btn btn-primary btn-sm" href="../../controllers/productos.php?accion=modificar&id=<?php echo $producto['id_producto']; ?>">Modificar</a>
                                            <a class="btn btn-danger btn-sm" href="../../controllers/productos.php?accion=eliminar&id=<?php echo $producto['id_producto']; ?>" 
                                               onclick="return confirm('¿Está seguro de eliminar este producto?');">Eliminar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="7" class="text-center">No hay productos registrados</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div class="text-center mb-4">
                        <a href="../../reportes_pdf/r_productos.php" class="btn btn-primary btn-lg">Generar PDF de Productos</a>
                    </div>
                    <div class="text-center mb-4">
                        <a href="../../reportes_excel/r_productos.php" class="btn btn-success btn-lg">Generar Excel de Productos</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    window.onload = function() {
        <?php foreach ($productos as $producto): ?>
            JsBarcode("#barcode-<?php echo $producto['id_producto']; ?>", "<?php echo $producto['id_producto']; ?>", {
                format: "CODE128", 
                displayValue: true, 
                fontSize: 14, 
                width: 2, 
                height: 40 
            });
        <?php endforeach; ?>
    };
</script>
</body>
</html>