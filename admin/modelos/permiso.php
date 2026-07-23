<?php

require_once(__DIR__ . '/../model.php');

class Permiso extends Model {

    function crear($datos) {
        if (empty($datos['permiso']) || strlen($datos['permiso']) > 50) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "INSERT INTO permiso (permiso) VALUES (:permiso)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':permiso', $datos['permiso'], PDO::PARAM_STR);
            $resultado = $stmt->execute();

            $this->conn->commit();
            return $resultado;

        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al crear el permiso: " . $e->getMessage());
        }
    }

    function modificar($datos, $id) {
        if (!is_numeric($id) || empty($datos['permiso'])) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            // Verificar si ya existe un permiso con ese nombre y otro ID
            $sql = "SELECT COUNT(*) FROM permiso WHERE permiso = :permiso AND id_permiso != :id_permiso";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':permiso', $datos['permiso'], PDO::PARAM_STR);
            $stmt->bindParam(':id_permiso', $id, PDO::PARAM_INT);
            $stmt->execute();
            $existe = $stmt->fetchColumn();

            if ($existe > 0) {
                $this->conn->rollback();
                return false;
            }

            $sql = "UPDATE permiso SET permiso = :permiso WHERE id_permiso = :id_permiso";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':permiso', $datos['permiso'], PDO::PARAM_STR);
            $stmt->bindParam(':id_permiso', $id, PDO::PARAM_INT);
            $resultado = $stmt->execute();

            $this->conn->commit();
            return $resultado;

        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al modificar el permiso: " . $e->getMessage());
        }
    }

    function eliminar($id) {
        if (!is_numeric($id)) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "DELETE FROM permiso WHERE id_permiso = :id_permiso";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_permiso', $id, PDO::PARAM_INT);
            $stmt->execute();

            $cantidad = $stmt->rowCount();
            $this->conn->commit();
            return $cantidad;

        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al eliminar el permiso: " . $e->getMessage());
        }
    }

    function leer() {
        $this->conectar();
        $sql = "SELECT * FROM permiso ORDER BY id_permiso";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function leerUno($id) {
        $this->conectar();
        $sql = "SELECT * FROM permiso WHERE id_permiso = :id_permiso";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_permiso', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
