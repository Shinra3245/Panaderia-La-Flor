<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen de Compra</title>
</head>
<body>
    <h2>Resumen de tu compra</h2>

    <?php if (!empty($_SESSION['carrito'])): ?>
        <ul>
            <?php foreach ($_SESSION['carrito'] as $item): ?>
                <li>
                    ID Producto: <?php echo htmlspecialchars($item['id_producto']); ?> —
                    Cantidad: <?php echo htmlspecialchars($item['cantidad']); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Tu carrito está vacío.</p>
    <?php endif; ?>
</body>
</html>
