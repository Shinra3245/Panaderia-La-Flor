<?php
if (session_status() === PHP_SESSION_NONE) session_start(); 
$usuario_autenticado = isset($_SESSION['correo']);
$nombre_usuario = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : ''; 
$permisos_usuario = isset($_SESSION['permisos']) ? $_SESSION['permisos'] : []; 
include_once(__DIR__ . '/sucursal.php');
require_once(__DIR__ . '/model.php');
$app = new Model();
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panadería La Flor</title>
    <link rel="stylesheet" href="/panaderia//css/index.css">
    <link rel="stylesheet" href="/panaderia/css/Lista_sucursal.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick-theme.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/slick-carousel/slick/slick.min.js"></script>
</head>

<div class="sucursal-container">
    <form action="productos.php" method="GET">
        <label for="sucursal">Selecciona tu sucursal:</label>
        <select name="sucursal" id="sucursal">
            <option value="">-- Seleccionar --</option>
            <?php
            foreach ($sucursales_dropdown as $sucursal)  {
                echo "<option value='" . $sucursal['id_sucursal'] . "'>" . $sucursal['nombre'] . "</option>";
            }
            ?>
        </select>
         <button type="submit" class="btn-recoger">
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

<header>
    <div class="logo-titulo">
        <img src="/panaderia/images/La_flor_logo.jpeg" class="logo">
        <h1 class="titulo"><a href="../../vistas/index.php" >Panaderia La Flor</a></h1>
        <nav>
            <ul>
                <li><a href="../../vistas/nosotros.php">Nosotros</a></li>
                <li><a href="../../vistas/sucursales.php">Sucursales</a></li>
                <li><a href="../../vistas/productos.php">Productos</a></li>
                <li><a href="../../vistas/#">Promociones</a></li>
                <li><a href="../../vistas/#">Lo nuevo</a></li>
                <li><a href="../../vistas/blog.php">blog</a></li>

                <?php if ($usuario_autenticado): ?>
                    <li><a href="../admin/controllers/login.php?accion=logout">Cerrar Sesión</a></li>
                    <div class='rectangulo'>
                        <ul>
                            <li><span>Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?>!</span></li>
                        </ul>
                    </div>
                    <?php
                    if (isset($_SESSION['permisos']) && in_array('administracion', $_SESSION['permisos'])): ?>
                        <li><a href="../admin/views/panel_admin/panel_admin.php">Panel Admin</a></li>
                    <?php endif; ?>

                <?php endif; ?>
            </ul>
        </nav>
        <div class="iconos-header">
            <lord-icon
                src="https://cdn.lordicon.com/iuvnsegf.json"
                trigger="hover"
                state="hover-rotation"
                style="width:50px;height:50px">
            </lord-icon>
            <a href="../vistas/usuarios.php">
                <lord-icon
                    src="https://cdn.lordicon.com/hhljfoaj.json"
                    trigger="hover"
                    state="hover-looking-around"
                    style="width:50px;height:50px; cursor: pointer;">
                </lord-icon>
            </a>
            <a href="../vistas/transaccion.php">
            <lord-icon
                src="https://cdn.lordicon.com/hwpohgdf.json"
                trigger="hover"
                stroke="bold"
                style="width:50px;height:50px">
            </lord-icon>
            </a>
        </div>
    </div>
</header>




