<div id="forgotForm" style="display: none;">
    <h2>Recuperar Contraseña</h2>
    <p>Ingresa tu correo para restablecer la contraseña.</p>
    <form method="POST" action="/panaderia/admin/controllers/login.php?accion=cambiar">
        <input type="email" name="datos[correo]" placeholder="Correo Electrónico" required>
        <button type="submit" name="enviar" class="btn-login">Entrar</button>
    </form>
    <p>¿Recordaste tu contraseña? <span class="link" id="showLoginFromForgot">Inicia sesión</span></p>
</div>
