<?php
require_once (__DIR__.'/../model.php');

class UsuarioRol extends Model {

    function crear($datos) {
        if (!isset($datos['id_usuario']) || !isset($datos['id_rol'])) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            // Verificar si ya existe la relación usuario-rol
            $sql = "SELECT COUNT(*) as cantidad FROM usuario_rol WHERE id_usuario = :id_usuario AND id_rol = :id_rol";
            $verificar = $this->conn->prepare($sql);
            $verificar->bindParam(':id_usuario', $datos['id_usuario'], PDO::PARAM_INT);
            $verificar->bindParam(':id_rol', $datos['id_rol'], PDO::PARAM_INT);
            $verificar->execute();
            $resultado = $verificar->fetch(PDO::FETCH_ASSOC);

            if ($resultado['cantidad'] > 0) {
                $this->conn->rollback();
                return false;  // Relación ya existe
            }

            // Crear la relación usuario-rol
            $sql = "INSERT INTO usuario_rol (id_usuario, id_rol) VALUES (:id_usuario, :id_rol)";
            $insertar = $this->conn->prepare($sql);
            $insertar->bindParam(':id_usuario', $datos['id_usuario'], PDO::PARAM_INT);
            $insertar->bindParam(':id_rol', $datos['id_rol'], PDO::PARAM_INT);
            $resultado = $insertar->execute();

            $this->conn->commit();
            return $resultado;  // Relación creada exitosamente
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception($e->getMessage());
        }
    }

    function modificar($datos, $id_usuario, $id_rol) {
        $this->conectar();
        $this->conn->beginTransaction();

        try {
            // Modificar la relación usuario-rol
            $sql = "UPDATE usuario_rol SET id_usuario = :id_usuario_new, id_rol = :id_rol_new 
                    WHERE id_usuario = :id_usuario_old AND id_rol = :id_rol_old";
            $actualizar = $this->conn->prepare($sql);
            $actualizar->bindParam(':id_usuario_new', $datos['id_usuario'], PDO::PARAM_INT);
            $actualizar->bindParam(':id_rol_new', $datos['id_rol'], PDO::PARAM_INT);
            $actualizar->bindParam(':id_usuario_old', $id_usuario, PDO::PARAM_INT);
            $actualizar->bindParam(':id_rol_old', $id_rol, PDO::PARAM_INT);
            $resultado = $actualizar->execute();

            $this->conn->commit();
            return $resultado;  // Relación modificada exitosamente
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception($e->getMessage());
        }
    }

    function eliminar($id_usuario, $id_rol) {
        $this->conectar();
        $this->conn->beginTransaction();
        try {
            // Eliminar la relación usuario-rol
            $sql = "DELETE FROM usuario_rol WHERE id_usuario = :id_usuario AND id_rol = :id_rol";
            $eliminar = $this->conn->prepare($sql);
            $eliminar->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $eliminar->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
            $eliminar->execute();
            $cantidad = $eliminar->rowCount();
            $this->conn->commit();
            return $cantidad;  // Retorna el número de relaciones eliminadas
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception($e->getMessage());
        }
    }

    function leer() {
    $this->conectar();
    $sql = "SELECT ur.id_usuario, ur.id_rol, u.nombre AS usuario, r.rol
            FROM usuario_rol ur
            JOIN usuario u ON ur.id_usuario = u.id_usuario
            JOIN rol r ON ur.id_rol = r.id_rol";
    $datos = $this->conn->prepare($sql);
    $datos->execute();
    return $datos->fetchAll(PDO::FETCH_ASSOC);
}


    function leerUno($id_usuario, $id_rol) {
        $this->conectar();
        $sql = "SELECT * FROM usuario_rol WHERE id_usuario = :id_usuario AND id_rol = :id_rol";
        $datos = $this->conn->prepare($sql);
        $datos->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
        $datos->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
        $datos->execute();
        $resultado = $datos->fetch(PDO::FETCH_ASSOC);
        return $resultado;  // Retorna una relación específica
    }
}
