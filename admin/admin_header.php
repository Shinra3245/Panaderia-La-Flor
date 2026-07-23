<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$usuario_autenticado = isset($_SESSION['validado']) && $_SESSION['validado'] === true;
$nombre_usuario = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : '';
$permisos_usuario = isset($_SESSION['permisos']) ? $_SESSION['permisos'] : []; 
require_once(__DIR__ . "/model.php");
$app = new Model();
$app->checar_permiso('administracion');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/panaderia//css/index.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Birthstone&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <script src="https://cdn.lordicon.com/lordicon.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header>
    <div class="logo-titulo">
        <img src="/panaderia/images/La_flor_logo.jpeg" class="logo">
        <h1 class="titulo"><a href="../../../vistas/index.php">Panadería La Flor</a></h1>
        <nav>
    <ul class="custom-navbar-nav">
        <li class="custom-nav-item"><a href="/panaderia/admin/views/panel_admin/panel_admin.php">Panel</a></li>
        <li class="custom-nav-item custom-dropdown">
            <a class="nav-link custom-dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Vista clientes
            </a>
            <ul class="custom-dropdown-menu">
                <li><a href="/panaderia/admin/views/sucursales/index.php">Sucursales</a></li>
                <li><a href="/panaderia/admin/views/productos/index.php">Productos</a></li>
                <li><a href="/panaderia/admin/views/categorias/index.php">Categorías</a></li>
                <li><a href="/panaderia/admin/views/blog.php">Blog</a></li>
            </ul>
        </li>
        <li class="custom-nav-item custom-dropdown">
            <a class="nav-link custom-dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Admin
            </a>
            <ul class="custom-dropdown-menu">
                <li><a href="/panaderia/admin/views/empleado/index.php">Empleados</a></li>
                <li><a href="/panaderia/admin/views/usuario/index.php">Usuarios</a></li>
                <li><a href="/panaderia/admin/views/usuario_rol/index.php">Usuario-Rol</a></li>
                <li><a href="/panaderia/admin/views/rol/index.php">Roles</a></li>
                <li><a href="/panaderia/admin/views/permiso/index.php">Permisos</a></li>
                <li><a href="/panaderia/admin/views/permiso_rol/index.php">Permiso_rol</a></li>
                <li><a href="/panaderia/admin/views/transaccion/index.php">Transacción</a></li>
            </ul>
        </li>
            <?php if ($usuario_autenticado): ?>
    <li>
        <form action="/panaderia/admin/controllers/login.php?accion=logout" method="POST">
            <button type="submit" class="btn btn-danger">Cerrar Sesión</button>
        </form>
    </li>
    <div class='rectangulo'>
            <ul><li><span>Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?>!</span></li></ul>
    </div>
            <?php endif; ?>
        </ul>
        </nav>
    </div>
</header>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
