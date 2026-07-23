<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

require_once(__DIR__ . '/../admin/conexion.php'); 
require_once(__DIR__ . '/../vendor/autoload.php');

class Model {
    protected $conn;
    protected $tipos;
    protected $max_tam;
     public function getConnection() {
        return $this->conn;
    }

    function __construct() {
        $db = new Database(); 
        $this->conn = $db->conectar();
    }

    function conectar() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    function get_max_tam() {
        $this->max_tam = 1024 * 1024; 
        return $this->max_tam;
    }

    function get_tipos() {
        $this->tipos = array('image/png', 'image/jpeg', 'image/gif');
        return $this->tipos;
    }

    function alerta($alerta) {
        include __DIR__ . '/alerta.php';
    }

    function cargar_img() {
        if (isset($_FILES) && !empty($_FILES['imagen']['name'])) {
            $imagen = $_FILES['imagen'];
            if ($imagen['size'] > $this->get_max_tam()) {
                return false;
            }
            if (!in_array($imagen['type'], $this->get_tipos())) {
                return false;
            }
            $extension = pathinfo($imagen['name'], PATHINFO_EXTENSION);
            $nombre = md5($imagen['name'] . random_int(1, 1000000)) . '.' . $extension;
            $rutaDestino = __DIR__ . '/../uploads/' . $nombre;
            if (move_uploaded_file($imagen['tmp_name'], $rutaDestino)) {
                return 'uploads/' . $nombre; 
            } else {
                return false;
            }
        }
        return false;
    }

    function validar_correo($correo){
        $expReg = '/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/';
        return preg_match($expReg, $correo);
    }

    function enviar_correo($destinatario, $asunto, $mensaje){
        $mail = new PHPMailer();
        $mail->isSMTP();  
        $mail->SMTPDebug = 0;
        $mail->Host = MAILSMTP;
        $mail->Port = MAILPORT;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->SMTPAuth = true;
        $mail->Username = MAILUSER;
        $mail->Password = MAILPASSWORD;
        $mail->setFrom(MAILUSER, 'Panaderia La Flor');
        $mail->addAddress($destinatario);
        $mail->Subject = $asunto;
        $mail->msgHTML($mensaje);
        return $mail->send();
    }

    function validar_token($correo, $token){
        $this->conectar();
        $sql = "SELECT correo FROM usuario WHERE correo = :correo AND token = :token"; 
        $datos = $this->conn->prepare($sql);
        $datos->bindParam(':correo', $correo, PDO::PARAM_STR);
        $datos->bindParam(':token', $token, PDO::PARAM_STR);
        $datos->execute();
        $resultado = $datos->fetch(PDO::FETCH_ASSOC);
        return isset($resultado['correo']);
    }

    function restablecer($correo, $contrasena, $token) {
    if ($this->validar_token($correo, $token)) {
        $this->conectar();
        $this->conn->beginTransaction();
        try {
 
            $sql = "SELECT correo, contraseya FROM usuario WHERE correo = :correo";
            $datos = $this->conn->prepare($sql);
            $datos->bindParam(':correo', $correo, PDO::PARAM_STR);
            $datos->execute();
            $resultado = $datos->fetch(PDO::FETCH_ASSOC);

            if (isset($resultado['correo'])) {
                echo "Contraseña antes de encriptar: " . $contrasena;  
                $contrasena = md5($contrasena);  
                echo "Contraseña encriptada (md5): " . $contrasena; 
                $sql = "UPDATE usuario SET contraseya = :contrasena, token = NULL WHERE correo = :correo";
                $datos = $this->conn->prepare($sql);
                $datos->bindParam(':contrasena', $contrasena, PDO::PARAM_STR);
                $datos->bindParam(':correo', $correo, PDO::PARAM_STR);
                $datos->execute();

                $this->conn->commit();
                return true; 
            }

            $this->conn->rollback();
            return false;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception($e->getMessage());
        }
    }
    return false;
}

    function registrar_usuario($datos) {
    $this->conectar();
    $this->conn->beginTransaction();

    try {
        $correo = $datos['correo'];
        $contrasena = md5($datos['contraseya']);
        $id_rol = $datos['id_rol'];
        $sql = "INSERT INTO usuario (correo, contraseya, nombre) VALUES (:correo, :contrasena, :nombre)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
        $stmt->bindParam(':contrasena', $contrasena, PDO::PARAM_STR);
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->execute();
        $id_usuario = $this->conn->lastInsertId();
        var_dump($id_usuario); 

        if ($id_rol == 9) {
            $sqlRol = "INSERT INTO usuario_rol (id_usuario, id_rol) VALUES (:id_usuario, :id_rol)";
            $stmtRol = $this->conn->prepare($sqlRol);
            $stmtRol->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmtRol->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
            $stmtRol->execute();
        }

        $telefono = $datos['telefono']; 
        $sqlCliente = "INSERT INTO cliente (id_usuario, telefono) VALUES (:id_usuario, :telefono)";
        $stmtCliente = $this->conn->prepare($sqlCliente);
        $stmtCliente->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmtCliente->bindParam(':telefono', $telefono, PDO::PARAM_STR);
        $stmtCliente->execute();
        $this->conn->commit();
        return true;

    } catch (PDOException $e) {
        $this->conn->rollback();
        throw new Exception("Error al registrar el usuario: " . $e->getMessage());
    }
}

    function login($correo, $contrasena){
    session_start();
    $_SESSION['validado'] = false;
    $_SESSION['roles'] = [];
    $_SESSION['permisos'] = [];
    $contrasena = md5($contrasena); 
    if ($this->validar_correo($correo)){
        $this->conectar();
        $sql = "SELECT * FROM usuario WHERE correo = :correo AND contraseya = :contrasena";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
        $stmt->bindParam(':contrasena', $contrasena, PDO::PARAM_STR);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($usuario) {
            $_SESSION['validado'] = true;
            $_SESSION['correo'] = $correo;
            $_SESSION['nombre'] = $usuario['nombre'];
            $sql = "SELECT r.rol FROM usuario u JOIN usuario_rol us ON u.id_usuario = us.id_usuario
                    JOIN rol r ON us.id_rol = r.id_rol WHERE u.correo = :correo";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            $stmt->execute();
            $_SESSION['roles'] = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'rol');
            $sql = "SELECT p.permiso FROM usuario u
                    JOIN usuario_rol ur ON u.id_usuario = ur.id_usuario
                    JOIN rol r ON ur.id_rol = r.id_rol
                    JOIN permiso_rol pr ON r.id_rol = pr.id_rol
                    JOIN permiso p ON pr.id_permiso = p.id_permiso
                    WHERE u.correo = :correo";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
            $stmt->execute();
            $_SESSION['permisos'] = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'permiso');

            return true; 
        } else {
            return false; 
        }
    }

    return false; 
}
    function logout() {
        session_start();
        session_unset();
        session_destroy();
        return true;
    }

    function checar_rol($roles) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    if (isset($_SESSION['validado']) && isset($_SESSION['roles']) && array_intersect($roles, $_SESSION['roles'])) {
        return true;
    }

    include(__DIR__ . '/advertencia.php');  
    exit;
}


function checar_permiso($permiso) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    if (isset($_SESSION['validado']) && in_array($permiso, $_SESSION['permisos'] ?? [])) {
        return true;
    }

    include(__DIR__ . '/advertencia.php');
    exit;
}

    public function getUsuarioByCorreo($correo) {
    $this->conectar();
    $sql = "SELECT u.id_usuario, u.correo, u.nombre, r.rol 
            FROM usuario u
            LEFT JOIN usuario_rol ur ON u.id_usuario = ur.id_usuario
            LEFT JOIN rol r ON ur.id_rol = r.id_rol
            WHERE u.correo = :correo";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPermisosByUsuario($id_usuario) {
    $this->conectar();
    $sql = "SELECT p.permiso
            FROM permiso p
            JOIN permiso_rol pr ON p.id_permiso = pr.id_permiso
            JOIN usuario_rol ur ON ur.id_rol = pr.id_rol
            WHERE ur.id_usuario = :id_usuario";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    function obtenerDatosDeCategorias() {
    $sql = "SELECT c.nombre AS categoria, COUNT(*) AS cantidad 
            FROM productos p
            JOIN categoria c ON p.id_categoria = c.id_categoria
            GROUP BY c.nombre";  
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}

public function checarCliente() {
    if (!isset($_SESSION['id_usuario'])) {
        echo "No se encuentra el id_usuario en la sesión.<br>";
        return false;  
    }

    $stmt = $this->conn->prepare("SELECT id_cliente FROM cliente WHERE id_usuario = :id_usuario");
    $stmt->bindParam(':id_usuario', $_SESSION['id_usuario'], PDO::PARAM_INT);
    $stmt->execute();
    $cliente = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($cliente) {
        echo "Cliente encontrado, ID: " . $cliente['id_cliente'] . "<br>";  
        return true; 
    } else {
        echo "El usuario no está registrado como cliente en la base de datos.<br>"; 
        return false;
    }
}








}