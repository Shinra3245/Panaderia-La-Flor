<?php
require_once "../admin/conexion.php";
$db = new Database();
$conn = $db->conectar();
$sucursal_id = isset($_SESSION['sucursal_id']) ? $_SESSION['sucursal_id'] : 1;
$sql = "SELECT p.nombre, p.descripcion, p.precio, p.imagen, i.stock 
        FROM productos p
        INNER JOIN inventario i ON p.id_producto = i.id_producto
        WHERE i.id_sucursal = ? AND i.stock > 0";

$stmt = $conn->prepare($sql);
$stmt->bindParam(1, $sucursal_id, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include "../admin/sucursal.php"; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>productos -panaderia la flor</title>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="../css/panaderia.css">
    <link rel="stylesheet" href="../css/lista_sucursal.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<body>
    <div class="sucursal-container">
        <form action="productos.php" method="GET">
            <label for="sucursal">Selecciona tu sucursal:</label>
            <select name="sucursal" id="sucursal">
                <option value="">-- Seleccionar --</option>
                <?php
                foreach ($sucursales as $sucursal) {
                    echo "<option value='" . $sucursal['id_sucursal'] . "'>" . $sucursal['nombre'] . "</option>";
                }
                ?>
            </select>
            <button type="submit">
                <lord-icon
                    src="https://cdn.lordicon.com/ljgptdru.json"
                    trigger="morph"
                    state="morph-fill"
                    colors="primary:#ffc738,secondary:#f24c00,tertiary:#c67d53"
                    style="width:25px;height:25px">
                </lord-icon>
                RECOGER
            </button>
        </form>
    </div>
    <!-- Encabezado -->
    <header>
        <div class="logo-titulo">
            <img src="../images/La_flor_logo.jpeg" class="logo">
            <h1 class="titulo"><a href="index.php" >Panaderia La Flor</a></h1>
            <nav>
                <ul>
                    <li><a href="nosotros.php">Nosotros</a></li>
                    <li><a href="sucursales.php">Sucursales</a></li>
                    <li><a href="productos.php">Productos</a></li>
                    <li><a href="#">Promociones</a></li>
                    <li><a href="#">Lo nuevo</a></li>
                    <li><a href="blog.php">blog</a></li>
                    <li><a href="#">Ordena Aquí</a></li>
                </ul>
            </nav>
            <div class="iconos-header">
                <lord-icon
                    src="https://cdn.lordicon.com/iuvnsegf.json"
                    trigger="hover"
                    state="hover-rotation"
                    style="width:50px;height:50px">
                </lord-icon>
                <?php
                session_start(); 
                $usuario_autenticado = isset($_SESSION['usuario']) ? $_SESSION['usuario'] : null;
                ?>
                <!-- icono usuario -->
                <lord-icon 
                    src="https://cdn.lordicon.com/hhljfoaj.json"
                    trigger="hover"
                    state="hover-looking-around"
                    style="width:50px;height:50px; cursor: pointer;"
                    onclick="openModal()">
                </lord-icon>
                <lord-icon
                src="https://cdn.lordicon.com/hwpohgdf.json"
                trigger="hover"
                stroke="bold"
                style="width:50px;height:50px">
                </lord-icon>
            </div>
        </div>
    </header>
    <!-- Modal (Ventana Emergente) -->
<div id="userModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2><?php echo ($usuario_autenticado) ? 'Acceder a Mi Cuenta' : 'Iniciar Sesión'; ?></h2>
        <p>
            <?php echo ($usuario_autenticado) ? 'Consulta tu perfil y pedidos desde tu cuenta.' : 'Accede para gestionar tu cuenta.'; ?>
        </p>
        <a href="<?php echo ($usuario_autenticado) ? 'usuarios.php' : 'usuarios.php'; ?>" class="btn-mi-cuenta">
            <?php echo ($usuario_autenticado) ? 'Ir a Mi Cuenta' : 'Iniciar Sesión'; ?>
        </a>
    </div>
</div>

    <!-- Cuadro de Navegación -->
    <section class="navegacion-blog">
        <span>Inicio > <strong>productos ></strong> <strong>Panaderia</strong></span>
    </section>

    <!-- Productos -->
    <div class="productos-container">
        <div class="productos-grid">
            <?php foreach ($result as $row) { ?>
                <div class="producto">
                    <img src="../<?php echo $row['imagen']; ?>" alt="<?php echo $row['nombre']; ?>">
                    <h3><a href="#" class="producto-link"><?php echo $row['nombre']; ?></a></h3>
                    <p><?php echo $row['descripcion']; ?></p>
                    <div class="precio-boton">
                        <span class="precio">$ <?php echo $row['precio']; ?></span>
                        <a href="producto.php?id=<?php echo $row['nombre']; ?>" class="comprar-link">
                            <div class="comprar-boton">
                                <span>Comprar</span>
                                <lord-icon src="https://cdn.lordicon.com/rhmhivzj.json" trigger="hover" style="width:30px;height:30px"></lord-icon>
                            </div>
                        </a>
                    </div>
                    <p><strong>Stock disponible:</strong> <?php echo $row['stock']; ?></p>
                </div>
            <?php } ?>
        </div>
    </div>

    <!-- Pie de Página -->
    <footer class="footer">
    <div class="footer-container">
        <div class="footer-top">
            <div class="footer-item">
                <lord-icon
                    src="https://cdn.lordicon.com/pbrgppbb.json"
                    trigger="hover"
                    colors="primary:#000000"
                    style="width:50px;height:50px">
                </lord-icon>
                <p>Pick Up en Tienda</p>
            </div>
            <div class="footer-item">
            <lord-icon
                    src="https://cdn.lordicon.com/ulnswmkk.json"
                    trigger="hover"
                    colors="primary:#000000"
                    style="width:50px;height:50px">
                </lord-icon>
                <p>Garantía de Satisfacción</p>
            </div>
            <div class="footer-item">
                    <lord-icon
                    src="https://cdn.lordicon.com/ozckswtv.json"
                    trigger="hover"
                    colors="primary:#000000"
                    style="width:50px;height:50px">
                </lord-icon>
                <p>Servicio al Cliente</p>
            </div>
            <div class="footer-item">
                <lord-icon
                    src="https://cdn.lordicon.com/xuyycdjx.json"
                    trigger="hover"
                    colors="primary:#000000"
                    style="width:50px;height:50px">
                </lord-icon>
                <p>Pago Seguro</p>
            </div>
        </div>
        <div class="footer-links">
            <div>
                <h3>Panadería La Flor</h3>
                <ul>
                    <li><a href="#">Eventos Especiales</a></li>
                    <li><a href="#">Bolsa de Trabajo</a></li>
                    <li><a href="#">Uber Eats</a></li>
                    <li><a href="#">Rappi</a></li>
                    <li><a href="#">Didi</a></li>
                </ul>
            </div>
            <div>
                <h3>Clientes</h3>
                <ul>
                    <li><a href="#">Mi Cuenta</a></li>
                    <li><a href="#">Facturación</a></li>
                    <li><a href="#">Atención a Clientes</a></li>
                </ul>
            </div>
            <div>
                <h3>Legales</h3>
                <ul>
                    <li><a href="#">Aviso de Privacidad</a></li>
                    <li><a href="#">Términos y Condiciones</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Panadería La Flor - Todos los derechos reservados.</p>
            <div class="redes">
                <a href="https://www.facebook.com/profile.php?id=100063488921478" target="_blank">
                    <lord-icon src="https://cdn.lordicon.com/xowsaqcr.json" trigger="hover" stroke="bold" state="hover-roll" style="width:70px;height:70px"></lord-icon>
                </a>
                <a href="https://www.instagram.com/" target="_blank">
                    <lord-icon src="https://cdn.lordicon.com/wgtaryar.json" trigger="hover" state="hover-rotate" style="width:70px;height:70px"></lord-icon>
                </a>
                <a href="https://x.com/" target="_blank">
                    <lord-icon src="https://cdn.lordicon.com/guvfanks.json" trigger="hover" stroke="bold" style="width:70px;height:70px"></lord-icon>
                </a>
                <a href="https://www.youtube.com" target="_blank">
                    <lord-icon src="https://cdn.lordicon.com/dhmtopei.json" trigger="morph" state="morph-logotype" style="width:70px;height:70px"></lord-icon>
                </a>
                <a href="https://www.tiktok.com/" target="_blank">
                    <lord-icon src="https://cdn.lordicon.com/olloccqm.json" trigger="hover" state="hover-dots" style="width:70px;height:70px"></lord-icon>
                </a>
            </div>
        </div>
    </div>
</footer>
<script src="../js/user.js" defer></script>
</body>
</html>