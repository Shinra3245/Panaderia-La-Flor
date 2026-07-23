<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../admin/conexion.php";

$db = new Database();
$conn = $db->conectar();

function obtenerProducto($conn, $id_producto) {
    $stmt = $conn->prepare("SELECT id_producto, nombre, precio, imagen, descripcion FROM productos WHERE id_producto = ?");
    $stmt->execute([$id_producto]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Procesar formulario para aumentar, disminuir o eliminar productos con formulario POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_producto']) && isset($_POST['accion'])) {
    $id = intval($_POST['id_producto']);
    $accion = $_POST['accion'];

    if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

    foreach ($_SESSION['carrito'] as $key => &$item) {
        if ($item['id_producto'] == $id) {
            if ($accion === 'incrementar') {
                $item['cantidad']++;
            } elseif ($accion === 'disminuir') {
                if ($item['cantidad'] > 1) {
                    $item['cantidad']--;
                }
            } elseif ($accion === 'eliminar') {
                unset($_SESSION['carrito'][$key]);
            }
            break;
        }
    }
    $_SESSION['carrito'] = array_values($_SESSION['carrito']);
    // Evitar reenviar formulario con redirección
    header('Location: transaccion.php');
    exit;
}

// Código para actualizar carrito desde otros formularios (como vista productos)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['productos'])) {
    foreach ($_POST['productos'] as $item) {
        $id = $item['id_producto'];
        $cantidad = (int) $item['cantidad'];
        if ($cantidad === 0) {
            foreach ($_SESSION['carrito'] ?? [] as $key => $carrito_item) {
                if ($carrito_item['id_producto'] == $id) {
                    unset($_SESSION['carrito'][$key]);
                    break;
                }
            }
            continue;
        }

        $producto = obtenerProducto($conn, $id);
        if (!$producto) continue;

        if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

        $existe = false;
        foreach ($_SESSION['carrito'] as &$carrito_item) {
            if ($carrito_item['id_producto'] == $id) {
                $carrito_item['cantidad'] = $cantidad;
                $existe = true;
                break;
            }
        }

        if (!$existe) {
            $_SESSION['carrito'][] = [
                'id_producto' => $producto['id_producto'],
                'producto' => $producto['nombre'],
                'precio' => $producto['precio'],
                'imagen' => $producto['imagen'],
                'descripcion' => $producto['descripcion'],
                'cantidad' => $cantidad
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .tabla-opaca {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
        }
        .btn-icon {
            border: none;
            background-color: #f8f9fa;
            font-size: 1.2rem;
            padding: 5px 10px;
            margin: 0 3px;
            cursor: pointer;
        }
        .btn-icon:hover {
            background-color: #e2e6ea;
        }
        form.inline {
            display: inline-block;
            margin: 0;
        }
    </style>
</head>

<?php include_once("../admin/header.php"); ?>

<body>
    <h2 class="text-center mt-4">Carrito</h2>

    <?php if (!empty($_SESSION['carrito'])): ?>
        <div class="container mt-4">
            <table class="table table-bordered table-hover tabla-opaca">
                <thead class="thead-dark">
                    <tr>
                        <th>Imagen</th>
                        <th>Producto</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                    <tbody>
                    <?php $total = 0; ?>
                    <?php foreach ($_SESSION['carrito'] as $item): ?>
                    <?php $subtotal = $item['precio'] * $item['cantidad']; ?>
                    <?php $total += $subtotal; ?>
                    <tr>
                    <td><img src="../admin/<?php echo htmlspecialchars($item['imagen']); ?>" width="100" height="100" style="object-fit: cover;"></td>
                    <td><?php echo htmlspecialchars($item['producto']); ?></td>
                    <td><?php echo htmlspecialchars($item['descripcion']); ?></td>
                    <td>$<?php echo number_format($item['precio'], 2); ?></td>
                    <td>
                    <form class="inline" method="post" action="transaccion.php" style="display:inline;">
                        <input type="hidden" name="id_producto" value="<?php echo $item['id_producto']; ?>">
                        <input type="hidden" name="accion" value="disminuir">
                        <button type="submit" class="btn-icon" title="Disminuir uno">➖</button>
                    </form>
                    <span style="margin: 0 8px; font-weight: bold;"><?php echo $item['cantidad']; ?></span>
                    <form class="inline" method="post" action="transaccion.php" style="display:inline;">
                        <input type="hidden" name="id_producto" value="<?php echo $item['id_producto']; ?>">
                        <input type="hidden" name="accion" value="incrementar">
                        <button type="submit" class="btn-icon" title="Agregar uno más">➕</button>
                    </form>
                    </td>
                    <td>$<?php echo number_format($subtotal, 2); ?></td>
                    <td>
                    <form class="inline" method="post" action="transaccion.php" onsubmit="return confirm('¿Eliminar este producto del carrito?');">
                        <input type="hidden" name="id_producto" value="<?php echo $item['id_producto']; ?>">
                        <input type="hidden" name="accion" value="eliminar">
                        <button type="submit" class="btn-icon" title="Eliminar producto">🗑️</button>
                    </form>
                    </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-right font-weight-bold">Total:</td>
                        <td><strong>$<?php echo number_format($total, 2); ?></strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
            <a href="procesar.php" class="btn btn-success">Finalizar compra</a>
        </div>
    <?php else: ?>
        <p class="text-center">Tu carrito está vacío.</p>
    <?php endif; ?>

<?php include_once("../admin/footer.php"); ?>
</body>
</html>
