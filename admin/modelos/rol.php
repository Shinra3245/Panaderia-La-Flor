<?php
require_once(__DIR__ . '/../model.php');

class Rol extends Model {

    function crear($datos) {
        if (!isset($datos['rol']) || strlen($datos['rol']) > 50) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "INSERT INTO rol (rol) VALUES (:rol)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':rol', $datos['rol'], PDO::PARAM_STR);
            $resultado = $stmt->execute();

            $this->conn->commit();
            return $resultado;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al crear rol: " . $e->getMessage());
        }
    }

    function modificar($datos, $id) {
        if (!isset($datos['rol']) || strlen(trim($datos['rol'])) == 0) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            // Verificar duplicados
            $sql = "SELECT COUNT(*) FROM rol WHERE rol = :rol AND id_rol != :id_rol";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':rol', $datos['rol'], PDO::PARAM_STR);
            $stmt->bindParam(':id_rol', $id, PDO::PARAM_INT);
            $stmt->execute();
            $existe = $stmt->fetchColumn();

            if ($existe > 0) {
                $this->conn->rollback();
                return false;
            }

            // Actualizar rol
            $sql = "UPDATE rol SET rol = :rol WHERE id_rol = :id_rol";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':rol', $datos['rol'], PDO::PARAM_STR);
            $stmt->bindParam(':id_rol', $id, PDO::PARAM_INT);
            $resultado = $stmt->execute();

            $this->conn->commit();
            return $resultado;
        } catch (Exception $e) {
            $this->conn->rollback();
            throw new Exception("Error al modificar rol: " . $e->getMessage());
        }
    }

    function eliminar($id) {
        if (!is_numeric($id)) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "DELETE FROM rol WHERE id_rol = :id_rol";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_rol', $id, PDO::PARAM_INT);
            $stmt->execute();
            $cantidad = $stmt->rowCount();

            $this->conn->commit();
            return $cantidad;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al eliminar rol: " . $e->getMessage());
        }
    }

    function leer() {
        $this->conectar();
        $sql = "SELECT id_rol, rol FROM rol ORDER BY id_rol";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function leerUno($id) {
        $this->conectar();
        $sql = "SELECT id_rol, rol FROM rol WHERE id_rol = :id_rol";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_rol', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
