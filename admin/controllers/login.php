<?php

require_once(__DIR__ . '/../model.php');
$app = new Model();
$conn = $app->getConnection();  
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'login';
$alerta = [];
switch ($accion) {
    case 'logout':
        if ($app->logout()) {
            header("Location: ../../vistas/index.php");
            exit;
        }
        break;

    case 'olvidar':
        include_once(__DIR__ . '/../login/olvidar.php');
        break;

    case 'cambiar':
        if (isset($_POST['enviar'])) {
            $datos = $_POST['datos'];
            $token = $app->cambiar_contrasena($datos['correo']);

            if ($token) {
                $enlace = "http://localhost/panaderia/admin/controllers/login.php?accion=restablecer&correo=" 
                        . urlencode($datos['correo']) . "&token=" . urlencode($token);

                $mensaje = "Estimado usuario, ingrese a este enlace para restablecer su cuenta: "
                         . "<a href='$enlace'>Presiona aquí</a>";

                $app->enviar_correo($datos['correo'], 'Restablecimiento de contraseña', $mensaje);

                header("Location: /panaderia/vistas/usuarios.php?mensaje= Se envió un correo para recuperar su contraseña, si la cuenta existe.");
                exit;
            } else {
                header("Location: /panaderia/vistas/usuarios.php?mensaje= Ocurrió un problema al procesar la solicitud.");
                exit;
            }
        }
        break;

    case 'restablecer':
    $datos = $_GET;
    if ($app->validar_correo($datos['correo']) && isset($datos['token']) && strlen($datos['token']) == 64) {
        if ($app->validar_token($datos['correo'], $datos['token'])) {
            include_once(__DIR__ . '/../login/restablecer.php');
        } else {
            header("Location: /panaderia/vistas/usuarios.php?mensaje= Token inválido o expirado.");
            exit;
        }
    } else {
        header("Location: /panaderia/vistas/usuarios.php?mensaje= Error al restablecer la contraseña.");
        exit;
    }
    break;

    case 'nueva':
    if (isset($_POST['enviar'])) {
        $datos = $_POST['datos'];
        $correo = $datos['correo'];
        $token = $datos['token'];
        echo "Contraseña antes de encriptar: " . $datos['contraseya'];  
        $nueva_contrasena = md5($datos['contraseya']);  
        echo "Contraseña encriptada (md5): " . $nueva_contrasena;  
        $resultado = $app->restablecer($correo, $nueva_contrasena, $token);
        
        if ($resultado) {
            header("Location: /panaderia/vistas/usuarios.php?mensaje= Contraseña restablecida correctamente, puedes iniciar sesión.");
            exit;
        } else {
            header("Location: /panaderia/vistas/usuarios.php?mensaje= Error al restablecer la contraseña.");
            exit;
        }
    }
    break;

    case 'register':
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['datos'])) {
        $datos = $_POST['datos'];

        $app->conectar();
        $app->getConnection()->beginTransaction();

        try {
            $correo = $datos['correo'];
            $contrasena = md5($datos['contraseya']);
            $id_rol = $datos['id_rol'];  
            $sql = "INSERT INTO usuario (correo, contraseya, nombre) VALUES (:correo, :contrasena, :nombre)";
            $stmt = $app->getConnection()->prepare($sql);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            $stmt->bindParam(':contrasena', $contrasena, PDO::PARAM_STR);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR); 
            $stmt->execute();
            $id_usuario = $app->getConnection()->lastInsertId();
            $sqlCliente = "INSERT INTO cliente (id_usuario, telefono) VALUES (:id_usuario, :telefono)";
            $stmtCliente = $app->getConnection()->prepare($sqlCliente);
            $stmtCliente->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmtCliente->bindParam(':telefono', $datos['telefono'], PDO::PARAM_STR);
            $stmtCliente->execute();
            $app->getConnection()->commit();
            header("Location: /panaderia/vistas/usuarios.php?mensaje=Usuario y cliente agregado correctamente");
            exit;
        } catch (PDOException $e) {
            $app->getConnection()->rollback();
            header("Location: /panaderia/vistas/usuarios.php?mensaje=Error al registrar el usuario: " . $e->getMessage());
            exit;
        }
    }
    break;


    case 'login':
default:
    if (isset($_POST['enviar'])) {
        $datos = $_POST['datos'];
        
        if ($app->login($datos['correo'], $datos['contraseya'])) {
            $usuario_info = $app->getUsuarioByCorreo($datos['correo']);
            $_SESSION['id_usuario'] = $usuario_info['id_usuario'];
            var_dump($_SESSION); 
            $permisos = $app->getPermisosByUsuario($usuario_info['id_usuario']);
            $_SESSION['validado'] = true;
            $_SESSION['correo'] = $usuario_info['correo'];
            $_SESSION['nombre'] = $usuario_info['nombre']; 
            $_SESSION['permisos'] = array_column($permisos, 'permiso');  
            
            if (in_array('administracion', $_SESSION['permisos'])) {
                header('Location: ../views/panel_admin/panel_admin.php');
                exit;  
            } else {
                header('Location: ../../vistas/index.php');
                exit; 
            }
        } else {
            header("Location: /panaderia/vistas/usuarios.php?error=Correo o contraseña incorrectos. Por favor, verifique sus datos.");
            exit;
        }
    }
    break;


}
?>