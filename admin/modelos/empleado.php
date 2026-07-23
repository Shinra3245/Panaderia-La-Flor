<?php

require_once(__DIR__ . '/../model.php');

class Empleado extends Model {

    function crear($datos) {
    $this->conectar();
    $this->conn->beginTransaction();
    try {
        
        $sql = "SELECT COUNT(*) FROM usuario WHERE correo = :correo";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':correo', $datos['correo'], PDO::PARAM_STR);
        $stmt->execute();
        $existe = $stmt->fetchColumn();

        if ($existe > 0) {
            throw new Exception("El correo ya está registrado");
        }

        $sql = "INSERT INTO usuario (nombre, correo, contraseya) VALUES (:nombre, :correo, :contrasena)";
        $stmt = $this->conn->prepare($sql);
        $contrasena = md5($datos['contrasena']); 
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);  
        $stmt->bindParam(':correo', $datos['correo'], PDO::PARAM_STR);
        $stmt->bindParam(':contrasena', $contrasena, PDO::PARAM_STR);
        $stmt->execute();

        $id_usuario = $this->conn->lastInsertId();

        $sql = "INSERT INTO empleado (curp, rfc, nacimiento, id_usuario)
                VALUES (:curp, :rfc, :nacimiento, :id_usuario)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':curp', $datos['curp'], PDO::PARAM_STR);
        $stmt->bindParam(':rfc', $datos['rfc'], PDO::PARAM_STR);
        $stmt->bindParam(':nacimiento', $datos['nacimiento'], PDO::PARAM_STR);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();

        // Asignar rol de usuario al empleado
        $sql = "INSERT INTO usuario_rol (id_usuario, id_rol) VALUES (:id_usuario, 9)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();

        $this->conn->commit();
        return true;

    } catch (PDOException $e) {
        $this->conn->rollback();
        throw new Exception("Error al crear el empleado: " . $e->getMessage());
    }
}



    function modificar($datos, $id) {
    $this->conectar();
    $this->conn->beginTransaction();
    try {
        $sql = "SELECT id_usuario FROM empleado WHERE id_empleado = :id_empleado";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_empleado', $id, PDO::PARAM_INT);
        $stmt->execute();
        $id_usuario = $stmt->fetchColumn();

        if (!$id_usuario) throw new Exception("Usuario no encontrado");

        if (!empty($datos['nombre'])) {
            $sql = "UPDATE usuario SET nombre = :nombre WHERE id_usuario = :id_usuario";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
        }

        if (!empty($datos['contrasena'])) {
            $sql = "UPDATE usuario SET contraseya = :contrasena WHERE id_usuario = :id_usuario";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':contrasena', md5($datos['contrasena']), PDO::PARAM_STR);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
        }

        if (!empty($datos['correo'])) {
            $sql = "UPDATE usuario SET correo = :correo WHERE id_usuario = :id_usuario";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':correo', $datos['correo'], PDO::PARAM_STR);
            $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $stmt->execute();
        }

        $sql = "UPDATE empleado SET 
                    curp = :curp,
                    rfc = :rfc,
                    nacimiento = :nacimiento
                WHERE id_empleado = :id_empleado";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':curp', $datos['curp'], PDO::PARAM_STR);
        $stmt->bindParam(':rfc', $datos['rfc'], PDO::PARAM_STR);
        $stmt->bindParam(':nacimiento', $datos['nacimiento'], PDO::PARAM_STR);
        $stmt->bindParam(':id_empleado', $id, PDO::PARAM_INT);
        $resultado = $stmt->execute();

        $this->conn->commit();
        return $resultado;

    } catch (Exception $e) {
        $this->conn->rollback();
        throw new Exception("Error al modificar el empleado: " . $e->getMessage());
    }
}


    function eliminar($id) {
    $this->conectar();
    $this->conn->beginTransaction();
    try {
        $sql = "SELECT id_usuario FROM empleado WHERE id_empleado = :id_empleado";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_empleado', $id, PDO::PARAM_INT);
        $stmt->execute();
        $id_usuario = $stmt->fetchColumn();

        if (!$id_usuario) throw new Exception("Usuario no encontrado");

        // Eliminar el usuario asociado
        $sql = "DELETE FROM usuario WHERE id_usuario = :id_usuario";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $stmt->execute();

        // Eliminar empleado
        $sql = "DELETE FROM empleado WHERE id_empleado = :id_empleado";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_empleado', $id, PDO::PARAM_INT);
        $stmt->execute();

        $this->conn->commit();
        return $stmt->rowCount();

    } catch (PDOException $e) {
        $this->conn->rollback();
        throw new Exception("Error al eliminar el empleado: " . $e->getMessage());
    }
}


     function leer() {
    $this->conectar();
    $sql = "SELECT e.id_empleado, u.nombre, e.rfc, e.curp, u.correo 
            FROM empleado e
            JOIN usuario u ON e.id_usuario = u.id_usuario
            ORDER BY e.id_empleado";  
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    function leerUno($id) {
        $this->conectar();
        $sql = "SELECT e.*, u.correo 
                FROM empleado e
                JOIN usuario u ON e.id_usuario = u.id_usuario
                WHERE e.id_empleado = :id_empleado";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_empleado', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
