<?php
require_once(__DIR__ . "/../../modelos/productos.php");
require_once(__DIR__ . "/../../modelos/categorias.php");
$productoModel = new Producto();
$categoriaModel = new Categoria();
$id_producto = isset($_GET['id']) ? $_GET['id'] : null;
$info = $id_producto ? $productoModel->leerUno($id_producto) : null;
$categorias = $categoriaModel->leer();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id_producto ? "Modificar Producto" : "Agregar Nuevo Producto"; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <?php include(__DIR__."/../../admin_header.php"); ?>

    <div class="container mt-4">
        <div class="card p-4 shadow-lg">
            <h4 class="text-center"><?php echo $id_producto ? "Modificar Producto" : "Agregar Nuevo Producto"; ?></h4>
            <form method="POST" action="productos.php?accion=<?php echo $id_producto ? "modificar&id=" . $id_producto : "crear"; ?>" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nombre" class="font-weight-bold">Nombre del Producto</label>
                    <input type="text" class="form-control" id="nombre" name="datos[nombre]" value="<?php echo $info['nombre'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="descripcion" class="font-weight-bold">Descripción</label>
                    <textarea class="form-control" id="descripcion" name="datos[descripcion]" rows="3"><?php echo $info['descripcion'] ?? ''; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="precio" class="font-weight-bold">Precio</label>
                    <input type="number" step="0.01" class="form-control" id="precio" name="datos[precio]" value="<?php echo $info['precio'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="categoria" class="font-weight-bold">Categoría</label>
                    <select class="form-control" id="categoria" name="datos[id_categoria]" required>
                        <option value="">Seleccione una categoría</option>
                        <?php foreach ($categorias as $categoria) { ?>
                            <option value="<?php echo $categoria['id_categoria']; ?>" 
                                <?php echo ($info && $info['id_categoria'] == $categoria['id_categoria']) ? 'selected' : ''; ?>>
                                <?php echo $categoria['nombre']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="imagen" class="font-weight-bold">Imagen</label>
                    <input type="file" class="form-control-file" id="imagen" name="imagen" accept=".jpg, .jpeg, .png">
                    <?php if ($info && !empty($info['imagen'])): ?>
                        <p>Imagen actual:</p>
                        <img src="/panaderia/admin/<?php echo $info['imagen']; ?>" class="img-thumbnail" width="150">
                    <?php else: ?>
                        <p>No hay imagen disponible</p>
                    <?php endif; ?>
                </div>
                <div class="text-center mt-3">
                    <button type="submit" name="enviar" class="btn btn-primary">
                        <?php echo $id_producto ? "Guardar Cambios" : "Guardar Producto"; ?>
                    </button>
                    <a href="/panaderia/admin/views/productos/index.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
