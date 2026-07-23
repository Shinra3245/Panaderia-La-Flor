<?php
require_once "../admin/conexion.php";
$db = new Database();
$conn = $db->conectar();
$stmt = $conn->prepare("SELECT id_categoria, nombre FROM categoria");
$stmt->execute();
$categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
$where = "";
$params = [];

if (isset($_GET['categoria']) && is_numeric($_GET['categoria'])) {
    $where = "WHERE id_categoria = ?";
    $params[] = $_GET['categoria'];
}

$sql = "SELECT id_producto, nombre, descripcion, precio, imagen FROM productos $where";
$stmt = $conn->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panadería La Flor - Productos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/panaderia.css">
    <link rel="stylesheet" href="../css/lista_sucursal.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
    
<div id="userModal" class="modal" style="display: none;">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2>Iniciar Sesión</h2>
        <p>Por favor, inicia sesión para poder añadir productos al carrito.</p>
        <a href="usuarios.php" class="btn btn-primary">Iniciar Sesión</a>
    </div>
</div>

    <?php include_once("../admin/header.php"); ?>

    
    <section class="navegacion-blog">
        <span>Inicio > <strong>productos ></strong></span>
    </section>

    <div class="container py-5"> 
        <h1 class="text-center mb-4">Panadería La Flor</h1>

        
        <form method="GET" action="productos.php" class="mb-4 text-center">
            <label for="categoria">Filtrar por categoría:</label>
            <select name="categoria" id="categoria" onchange="this.form.submit()">
                <option value="">-- Mostrar todas --</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['id_categoria']; ?>" 
                        <?php if (isset($_GET['categoria']) && $_GET['categoria'] == $cat['id_categoria']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($cat['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>
    </div>

    <div class="productos-container">
        <div class="productos-grid">
<form id="formCarrito" action="transaccion.php" method="POST">
    <div class="productos-grid">
        <?php foreach ($productos as $p): ?>
            <div class="producto">
                <img src="../admin/<?php echo htmlspecialchars($p['imagen']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                <h5><?php echo htmlspecialchars($p['nombre']); ?></h5>
                <p><?php echo htmlspecialchars($p['descripcion']); ?></p>
                <p class="precio">$<?php echo number_format($p['precio'], 2); ?></p>

                <!-- ID del producto -->
                <input type="hidden" name="productos[<?php echo $p['id_producto']; ?>][id_producto]" value="<?php echo $p['id_producto']; ?>">

                <!-- Campo de cantidad -->
                <input type="number" name="productos[<?php echo $p['id_producto']; ?>][cantidad]" class="cantidad" min="0" placeholder="Cantidad">

                <!-- Botón individual -->
                <?php if (!$usuario_autenticado): ?>
    <button type="button" class="btn btn-warning mt-2" onclick="openModal()">Inicia sesión para comprar</button>
<?php else: ?>
    <button type="button" class="btn btn-primary mt-2 agregar-btn">Añadir al carrito</button>
<?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</form>


        </div>
    </div>

    <!-- Pie de Página -->
    <?php include_once("../admin/footer.php"); ?>

    <script src="../js/user.js" defer></script>

    <script>
document.querySelectorAll('.agregar-btn').forEach(boton => {
    boton.addEventListener('click', () => {
        const form = document.getElementById('formCarrito');
        const cantidades = form.querySelectorAll('.cantidad');

        const formTemp = document.createElement('form');
        formTemp.method = 'POST';
        formTemp.action = 'transaccion.php';

        cantidades.forEach(input => {
            const match = input.name.match(/\[(\d+)\]/);
            if (!match) return; // ignora si no coincide

            const idProducto = match[1];
            const cantidad = parseInt(input.value);

            if (!isNaN(cantidad) && cantidad >= 0) {
                const inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = `productos[${idProducto}][id_producto]`;
                inputId.value = idProducto;
                formTemp.appendChild(inputId);

                const inputCantidad = document.createElement('input');
                inputCantidad.type = 'hidden';
                inputCantidad.name = `productos[${idProducto}][cantidad]`;
                inputCantidad.value = cantidad;
                formTemp.appendChild(inputCantidad);
            }
        });

        document.body.appendChild(formTemp);
        formTemp.submit();
    });
});
</script>



</body>
</html>
