<?php
require_once(__DIR__ . '../../../model.php');
$id_sucursal = isset($_GET['id']) ? $_GET['id'] : null;
$info = $id_sucursal ? $sucursalModel->leerUno($id_sucursal) : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id_sucursal ? "Modificar Sucursal" : "Nueva Sucursal"; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include(__DIR__."/../../admin_header.php"); ?>
<div class="container mt-4">
    <div class="card p-4 shadow-lg">
        <h4 class="text-center mb-4">
            <?php echo $id_sucursal ? "Modificar Sucursal" : "Agregar Nueva Sucursal"; ?>
        </h4>
        <form method="POST" enctype="multipart/form-data" action="/panaderia/admin/controllers/sucursales.php?accion=<?php echo $id_sucursal ? "modificar&id=" . $id_sucursal : "crear"; ?>">
            <!-- Campo: Nombre de la Sucursal -->
            <div class="form-group mb-4">
                <label for="nombre" class="font-weight-bold">Nombre de la Sucursal</label>
                <input type="text" class="form-control" id="nombre" name="datos[nombre]" value="<?php echo $info['nombre'] ?? ''; ?>" required>
            </div>

            <!-- Campo: Dirección -->
            <div class="form-group mb-4">
                <label for="direccion" class="font-weight-bold">Dirección</label>
                <input type="text" class="form-control" id="direccion" name="datos[direccion]" value="<?php echo $info['direccion'] ?? ''; ?>" required>
            </div>

            <!-- Campo: Teléfono -->
            <div class="form-group mb-4">
                <label for="telefono" class="font-weight-bold">Teléfono</label>
                <input type="text" class="form-control" id="telefono" name="datos[telefono]" value="<?php echo $info['telefono'] ?? ''; ?>" required maxlength="12" oninput="formatTelefono(this)">
            </div>

            <script>
                function formatTelefono(input) {
                    let value = input.value.replace(/\D/g, '');  // Elimina todos los caracteres no numéricos
                    if (value.length <= 3) {
                        input.value = value;
                    } else if (value.length <= 6) {
                        input.value = value.slice(0, 3) + '-' + value.slice(3);
                    } else {
                        input.value = value.slice(0, 3) + '-' + value.slice(3, 6) + '-' + value.slice(6, 10);
                    }
                }
            </script>

            <!-- Campo: Imagen -->
            <div class="form-group mb-4">
                <label for="imagen" class="font-weight-bold">Imagen</label>
                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                <?php if ($info && !empty($info['imagen'])): ?>
                    <p>Imagen actual:</p>
                    <img src="/panaderia/admin/<?php echo $info['imagen']; ?>" class="img-thumbnail" width="150">
                <?php endif; ?>
            </div>

            <!-- Botones -->
            <div class="text-center">
                <button type="submit" name="enviar" class="btn btn-primary">
                    <?php echo $id_sucursal ? "Guardar Cambios" : "Guardar Sucursal"; ?>
                </button>
                <a href="/panaderia/admin/views/sucursales/index.php" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
