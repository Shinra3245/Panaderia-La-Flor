<?php

require_once(__DIR__ . '/../model.php');

class Usuario extends Model {

    function crear($datos) {
    if (empty($datos['correo']) || empty($datos['contrasena']) || empty($datos['nombre'])) {
        return false;
    }

    $this->conectar();
    $this->conn->beginTransaction();

    try {
        $sql = "SELECT COUNT(*) FROM usuario WHERE correo = :correo";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':correo', $datos['correo'], PDO::PARAM_STR);
        $stmt->execute();
        $existe = $stmt->fetchColumn();

        if ($existe > 0) {
            $this->conn->rollback();
            return false;
        }

        $sql = "INSERT INTO usuario (correo, contraseya, nombre) VALUES (:correo, :contrasena, :nombre)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':correo', $datos['correo'], PDO::PARAM_STR);
        $stmt->bindParam(':contrasena', md5($datos['contrasena']), PDO::PARAM_STR);
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $resultado = $stmt->execute();

        $this->conn->commit();
        return $resultado;

    } catch (PDOException $e) {
        $this->conn->rollback();
        throw new Exception("Error al crear usuario: " . $e->getMessage());
    }
}


    function modificar($datos, $id) {
    if (!is_numeric($id)) {
        return false;
    }

    $this->conectar();
    $this->conn->beginTransaction();

    try {
        $sql = "SELECT COUNT(*) FROM usuario WHERE correo = :correo AND id_usuario != :id_usuario";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':correo', $datos['correo'], PDO::PARAM_STR);
        $stmt->bindParam(':id_usuario', $id, PDO::PARAM_INT);
        $stmt->execute();
        $existe = $stmt->fetchColumn();

        if ($existe > 0) {
            $this->conn->rollback();
            return false;
        }

        // Construir query dinámico según si viene contraseña o no
        if (!empty($datos['contrasena'])) {
            $sql = "UPDATE usuario SET correo = :correo, contraseya = :contrasena, nombre = :nombre WHERE id_usuario = :id_usuario";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':correo', $datos['correo'], PDO::PARAM_STR);
            $stmt->bindParam(':contrasena', md5($datos['contrasena']), PDO::PARAM_STR);
            $stmt->bindParam(':id_usuario', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        } else {
            $sql = "UPDATE usuario SET correo = :correo, nombre = :nombre WHERE id_usuario = :id_usuario";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':correo', $datos['correo'], PDO::PARAM_STR);
            $stmt->bindParam(':id_usuario', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        }

        $resultado = $stmt->execute();
        $this->conn->commit();
        return $resultado;

    } catch (Exception $e) {
        $this->conn->rollback();
        throw new Exception("Error al modificar usuario: " . $e->getMessage());
    }
}


    function eliminar($id) {
        if (!is_numeric($id)) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "DELETE FROM usuario WHERE id_usuario = :id_usuario";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_usuario', $id, PDO::PARAM_INT);
            $stmt->execute();
            $cantidad = $stmt->rowCount();

            $this->conn->commit();
            return $cantidad;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al eliminar usuario: " . $e->getMessage());
        }
    }

    function leer() {
    $this->conectar();
    $sql = "SELECT id_usuario, correo, nombre FROM usuario ORDER BY id_usuario";  // Asegúrate de que "nombre" esté incluido aquí
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);  // El nombre también debe estar en el resultado
}


    function leerUno($id) {
        $this->conectar();
        $sql = "SELECT * FROM usuario WHERE id_usuario = :id_usuario";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_usuario', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    function obtenerUsuarios() {
        $this->conectar();
        $sql = "SELECT id_usuario, correo FROM usuario ORDER BY id_usuario";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
