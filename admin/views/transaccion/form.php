<?php
require_once(__DIR__ . "/../../controllers/transaccion.php");
require_once(__DIR__ . '../../../model.php');
$app = new Model();
$app->checar_permiso('administracion');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($_GET['id']) ? "Modificar Transacción #" . htmlspecialchars($_GET['id']) : "Nueva Transacción"; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<?php include(__DIR__."/../../admin_header.php"); ?>
<div class="container mt-4">
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white text-center">
            <h2>
                <?= isset($_GET['id']) ? 'Modificar Transacción #' . htmlspecialchars($_GET['id']) : 'Nueva Transacción'; ?>
            </h2>
        </div>
        <div class="card-body">
            <form method="POST" action="transaccion.php?accion=<?= isset($_GET['id']) ? 'modificar&id=' . $_GET['id'] : 'crear' ?>">

                <!-- Select de Empleado -->
                <div class="form-group text-center">
                    <label for="id_empleado" class="font-weight-bold">Empleado</label>
                    <div class="input-group mb-3">
                        <select class="form-control text-center" id="id_empleado" name="datos[id_empleado]" required>
                            <option value="">Seleccione un empleado</option>
                            <?php foreach ($empleados as $empleado): ?>
                                <option value="<?= $empleado['id_empleado'] ?>"
                                    <?= (isset($info['id_empleado']) && $info['id_empleado'] == $empleado['id_empleado']) ? 'selected' : '' ?>>
                                    <?= $empleado['empleado'] ?> <!-- Mostrar nombre del empleado -->
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Select de Cliente -->
<div class="form-group text-center">
    <label for="id_cliente" class="font-weight-bold">Cliente</label>
    <div class="input-group mb-3">
        <select class="form-control text-center" id="id_cliente" name="datos[id_cliente]" required>
            <option value="">Seleccione un cliente</option>
            <?php foreach ($clientes as $cliente): ?>
                <option value="<?= $cliente['id_cliente'] ?>"  
                    <?= (isset($info['id_cliente']) && $info['id_cliente'] == $cliente['id_cliente']) ? 'selected' : '' ?>>
                    <?= $cliente['cliente'] ?> <!-- Mostrar nombre del cliente -->
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>


         

                <!-- Select de Sucursal -->
                <div class="form-group text-center">
                    <label for="id_sucursal" class="font-weight-bold">Sucursal</label>
                    <div class="input-group mb-3">
                        <select class="form-control text-center" id="id_sucursal" name="datos[id_sucursal]" required>
                            <option value="">Seleccione una sucursal</option>
                            <?php foreach ($sucursales as $sucursal): ?>
                                <option value="<?= $sucursal['id_sucursal'] ?>"
                                    <?= (isset($info['id_sucursal']) && $info['id_sucursal'] == $sucursal['id_sucursal']) ? 'selected' : '' ?>>
                                    <?= $sucursal['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Fecha -->
                <div class="form-group text-center">
                    <label for="fecha" class="font-weight-bold">Fecha</label>
                    <div class="input-group mb-3">
                        <input type="date" class="form-control text-center" id="fecha" name="datos[fecha]"
                            value="<?= isset($info['fecha']) ? $info['fecha'] : ''; ?>" required>
                    </div>
                </div>

                <!-- Botones -->
                <div class="text-center">
                    <button type="submit" name="enviar" class="btn btn-success btn-lg">
                        <?= isset($_GET['id']) ? 'Actualizar' : 'Crear'; ?>
                    </button>
                    <a href="/panaderia/admin/views/transaccion/index.php" class="btn btn-secondary btn-lg">Cancelar</a>
                </div>

                <?php if (!isset($_GET['id'])): ?>
                    <!-- Sección de productos y cantidades (solo al CREAR) -->
                    <div class="form-group text-center">
                        <label class="font-weight-bold">Productos</label>
                        <div id="productos-container">
                            <div class="row mb-2 producto-item">
                                <div class="col-md-6">
                                    <select name="productos[0][id]" class="form-control" required>
                                        <option value="">Seleccione un producto</option>
                                        <?php foreach ($productos as $producto): ?>
                                            <option value="<?= $producto['id_producto'] ?>">
                                                <?= isset($producto['nombre']) ? $producto['nombre'] : 'Producto no disponible' ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="number" name="productos[0][cantidad]" class="form-control" placeholder="Cantidad" min="1" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="button" class="btn btn-danger btn-sm remove-producto">X</button>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="add-producto" class="btn btn-secondary btn-sm mt-2">Agregar otro producto</button>
                    </div>
                <?php endif; ?>
            </form>

            <?php if (isset($_GET['id'])): ?>
                <!-- Mostrar productos ya agregados -->
                <?php if (isset($detalles) && count($detalles) > 0): ?>
                    <h4 class="text-center mt-5">Productos Comprados</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered text-center mt-2">
                            <thead class="thead-light">
                                <tr>
                                    <th>Producto</th>
                                    <th>Cantidad</th>
                                    <th>Precio unitario</th>
                                    <th>Subtotal</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $total = 0;
                                    foreach ($detalles as $detalle):
                                        $subtotal = $detalle['cantidad'] * $detalle['precio'];
                                        $total += $subtotal;
                                ?>
                                <tr>
                                    <td><?= $detalle['producto'] ?></td>
                                    <td><?= $detalle['cantidad'] ?></td>
                                    <td>$<?= number_format($detalle['precio'], 2) ?></td>
                                    <td>$<?= number_format($subtotal, 2) ?></td>
                                    <td>
                                        <a href="transaccion_detalle.php?accion=eliminar&id_transaccion=<?= $_GET['id'] ?>&id_producto=<?= $detalle['id_producto'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('¿Deseas eliminar este producto de la transacción?');">
                                            Eliminar
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr class="font-weight-bold">
                                    <td colspan="3" class="text-right">Total:</td>
                                    <td colspan="2">$<?= number_format($total, 2) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>

                <!-- Agregar producto -->
                <h5 class="text-center mt-4">Agregar Producto a la Transacción</h5>
                <form method="POST" action="transaccion_detalle.php?accion=agregar&id_transaccion=<?= $_GET['id'] ?>">
                    <div class="form-row justify-content-center">
                        <div class="col-md-5 mb-3">
                            <select name="productos[0][id]" class="form-control text-center" required>
                                <option value="">Seleccione un producto</option>
                                <?php if (isset($productos)): ?>
                                    <?php foreach ($productos as $producto): ?>
                                        <option value="<?= $producto['id_producto'] ?>">
                                            <?= $producto['nombre'] ?> - $<?= number_format($producto['precio'], 2) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <input type="number" name="productos[0][cantidad]" min="1" class="form-control text-center" placeholder="Cantidad" required>
                        </div>
                        <div class="col-md-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-block">Agregar</button>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>

<script>
let productoIndex = 1;

document.addEventListener("DOMContentLoaded", function () {
    const addButton = document.getElementById('add-producto');
    
    if (addButton) {
        addButton.addEventListener('click', function () {
            const container = document.getElementById('productos-container');
            const original = container.querySelector('.producto-item');
            const clone = original.cloneNode(true);

            // Actualiza los índices de los campos de producto y cantidad
            clone.querySelectorAll('select, input').forEach((el) => {
                if (el.name.includes('productos')) {
                    const name = el.name.replace(/\[\d+\]/, `[${productoIndex}]`);  // Cambiar el índice
                    el.name = name;
                    el.value = ''; // Limpiar el valor
                }
            });

            container.appendChild(clone);
            productoIndex++; // Incrementar el índice para el siguiente producto
        });
    }

    // Eliminar un producto
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-producto')) {
            const items = document.querySelectorAll('.producto-item');
            if (items.length > 1) e.target.closest('.producto-item').remove();
        }
    });
});

</script>
