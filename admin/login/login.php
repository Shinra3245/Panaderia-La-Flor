<div id="loginForm">
    <h2>Iniciar Sesión</h2>
    <?php if (isset($mensaje)): ?>
        <p class="error"><?php echo htmlspecialchars($mensaje); ?></p>
    <?php endif; ?>
    
    <form method="POST" action="/panaderia/admin/controllers/login.php?accion=login">
        <input type="email" name="datos[correo]" placeholder="Correo Electrónico" required>
        <input type="password" name="datos[contraseya]" placeholder="Contraseña" required>
        <button type="submit" name="enviar" class="btn-login">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <span class="link" id="showRegister">Regístrate aquí</span></p>
    <p>¿Olvidaste tu contraseña? <span class="link" id="showForgot">Recuperar</span></p>
</div>
