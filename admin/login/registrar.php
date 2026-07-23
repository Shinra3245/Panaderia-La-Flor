<div id="registerForm" style="display: none;">
    <h2>Registro de Usuario</h2>
    <form method="POST" action="/panaderia/admin/controllers/login.php?accion=register">

        <input type="text" name="datos[nombre]" placeholder="Nombre completo" required>

        <input type="email" name="datos[correo]" placeholder="Correo Electrónico" required>
        <input type="password" name="datos[contraseya]" placeholder="Contraseña" required>
        <input type="text" name="datos[telefono]" placeholder="Teléfono" 
               required maxlength="10" pattern="^[0-9]{10}$" 
               title="El teléfono debe tener 10 dígitos numéricos">
        <select name="datos[id_rol]" required>
            <option value="1">Usuario</option>  
            <option value="9">Empleado</option>      
        </select>
        <button type="submit" name="enviar" class="btn-login">Registrarse</button>
    </form>
    <p>¿Ya tienes cuenta? <span class="link" id="showLoginFromRegister">Inicia sesión</span></p>
</div>
