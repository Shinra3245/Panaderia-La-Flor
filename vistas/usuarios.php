<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi cuenta - panaderia la flor</title>
    <link rel="stylesheet" href="../css/usuarios.css">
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
<body>
    <!-- Encabezado -->
    <?php include_once("../admin/header.php"); ?>

    <!-- Cuadro de Navegación -->
    <section class="navegacion-blog">
        <span>Inicio > <strong>Mi cuenta</strong></span>
    </section>
    <div class="form-wrapper">
    <div class="form-container">
        <h2>Conectarme a mi cuenta</h2>
        <p>Ingresa tu e-mail y contraseña:</p>

        <?php
        // Capturamos el mensaje de error si lo hay en la URL
        $mensaje = isset($_GET['error']) ? $_GET['error'] : "";
        ?>

        <?php if ($mensaje): ?>
        <div class="alert alert-danger">
            <?php echo $mensaje; ?>
        </div>
        <?php endif; ?>

        <div class="container">
            <?php include("../admin/login/login.php"); ?>
            <?php include("../admin/login/registrar.php"); ?>
            <?php if (isset($_GET['mensaje'])): ?>
    <script>
        alert("<?php echo htmlspecialchars($_GET['mensaje']); ?>");
    </script>
<?php endif; ?>

            <?php include("../admin/login/olvidar.php"); ?>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $("#showRegister").click(function() {
                $("#loginForm").hide();
                $("#forgotForm").hide();
                $("#registerForm").fadeIn();
            });

            $("#showLogin").click(function() {
                $("#registerForm").hide();
                $("#forgotForm").hide();
                $("#loginForm").fadeIn();
            });

            $("#showLogin2").click(function() {
                $("#forgotForm").hide();
                $("#registerForm").hide();
                $("#loginForm").fadeIn();
            });

            $("#showForgot").click(function() {
                $("#loginForm").hide();
                $("#registerForm").hide();
                $("#forgotForm").fadeIn();
            });

            $("#showLoginFromRegister, #showLoginFromForgot").click(function() {
            $("#registerForm").hide();
            $("#forgotForm").hide();
            $("#loginForm").fadeIn();
            });

        });
    </script>
</body>
</html>