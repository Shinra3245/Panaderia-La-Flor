<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi cuenta - panadería la flor</title>
    <link rel="stylesheet" href="/panaderia/css/restablecer.css">
</head>
<body>
    <!-- Encabezado -->
    <?php include_once("../header_restablecer.php"); ?>

    <h1 class="text-center">Restablecer Contraseña</h1>
    <main class="restablecer-form col d-flex justify-content-center">
        <form class="col-4" method="POST" action="../../admin/controllers/login.php?accion=nueva">
            <div class="restablecer-field mb-4">
                <input type="email" name="datos[correo]" class="restablecer-input" value="<?php echo htmlspecialchars($datos['correo']); ?>" readonly required />
                <label class="restablecer-label">Dirección de Correo</label>
            </div>

            <!-- Nueva contraseña -->
            <div class="restablecer-field mb-4">
                <input type="password" name="datos[contraseya]" class="restablecer-input" required />
                <label class="restablecer-label">Nueva Contraseña</label>
            </div>

            <!-- Token oculto -->
            <input type="hidden" name="datos[token]" value="<?php echo htmlspecialchars($datos['token']); ?>" />

            <!-- Botón de enviar -->
            <div class="text-center">
                <button type="submit" name="enviar" class="restablecer-button">Restablecer Contraseña</button>
            </div>
        </form>
    </main>
</body>
</html>
