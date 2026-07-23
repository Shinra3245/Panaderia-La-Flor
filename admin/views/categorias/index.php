<?php
require_once("../../modelos/categorias.php");
require_once("../../model.php"); 
$app = new Model();
$app->checar_permiso('administracion'); 
$categoriaModel = new Categoria(); 
$categorias = $categoriaModel->leer(); 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>administrador-panaderia la flor</title>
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
            <h2>Lista de Categorías</h2>
        </div>
        <div class="card-body">
            <a class="btn btn-success mb-3" href="../../controllers/categorias.php?accion=crear">Nueva Categoría</a>

            <div class="table-responsive">
                <table class="table table-hover table-bordered text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categorias)): ?>
                            <?php foreach ($categorias as $categoria): ?>
                                <tr>
                                    <td><?php echo $categoria['id_categoria']; ?></td>
                                    <td><?php echo $categoria['nombre']; ?></td>
                                    <td><?php echo $categoria['descripcion']; ?></td>
                                    <td>
                                        <a class="btn btn-primary btn-sm" href="../../controllers/categorias.php?accion=modificar&id=<?php echo $categoria['id_categoria']; ?>">Modificar</a>
                                        <a class="btn btn-danger btn-sm" href="../../controllers/categorias.php?accion=eliminar&id=<?php echo $categoria['id_categoria']; ?>" 
                                            onclick="return confirm('¿Está seguro de eliminar esta categoría?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center">No hay categorías registradas</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="text-center mb-4">
                    <a href="../../reportes_pdf/r_categorias.php" class="btn btn-primary btn-lg">Generar PDF de Productos</a>
                </div>
                <div class="text-center mb-4">
                    <a href="../../reportes_excel/r_categorias.php" class="btn btn-success btn-lg">Generar Excel de Productos</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
