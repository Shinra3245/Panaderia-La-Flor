<?php
require_once(__DIR__ . '/../model.php');

class PermisoRol extends Model {

    // Crear una relación permiso-rol
    function crear($datos) {
        if (empty($datos['id_permiso']) || empty($datos['id_rol'])) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "INSERT INTO permiso_rol (id_permiso, id_rol) VALUES (:id_permiso, :id_rol)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_permiso', $datos['id_permiso'], PDO::PARAM_INT);
            $stmt->bindParam(':id_rol', $datos['id_rol'], PDO::PARAM_INT);
            $resultado = $stmt->execute();

            $this->conn->commit();
            return $resultado;

        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al crear la relación Permiso-Rol: " . $e->getMessage());
        }
    }

    // Modificar una relación permiso-rol
    function modificar($datos, $id_permiso, $id_rol) {
        if (empty($datos['id_permiso']) || empty($datos['id_rol'])) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "UPDATE permiso_rol SET id_permiso = :id_permiso, id_rol = :id_rol
                    WHERE id_permiso = :id_permiso_old AND id_rol = :id_rol_old";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_permiso', $datos['id_permiso'], PDO::PARAM_INT);
            $stmt->bindParam(':id_rol', $datos['id_rol'], PDO::PARAM_INT);
            $stmt->bindParam(':id_permiso_old', $id_permiso, PDO::PARAM_INT);
            $stmt->bindParam(':id_rol_old', $id_rol, PDO::PARAM_INT);
            $resultado = $stmt->execute();

            $this->conn->commit();
            return $resultado;

        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al modificar la relación Permiso-Rol: " . $e->getMessage());
        }
    }

    // Eliminar una relación permiso-rol
    function eliminar($id_permiso, $id_rol) {
        if (empty($id_permiso) || empty($id_rol)) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "DELETE FROM permiso_rol WHERE id_permiso = :id_permiso AND id_rol = :id_rol";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_permiso', $id_permiso, PDO::PARAM_INT);
            $stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
            $stmt->execute();

            $cantidad = $stmt->rowCount();
            $this->conn->commit();
            return $cantidad;

        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al eliminar la relación Permiso-Rol: " . $e->getMessage());
        }
    }

    // Obtener todas las relaciones entre permisos y roles
    function leer() {
        $this->conectar();

        $sql = "SELECT 
                    permiso_rol.id_permiso, 
                    permiso.permiso, 
                    permiso_rol.id_rol, 
                    rol.rol 
                FROM permiso_rol
                JOIN permiso ON permiso_rol.id_permiso = permiso.id_permiso
                JOIN rol ON permiso_rol.id_rol = rol.id_rol
                ORDER BY permiso_rol.id_permiso";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener una relación específica entre permiso y rol
    function leerUno($id_permiso, $id_rol) {
        $this->conectar();

        $sql = "SELECT pr.id_permiso, pr.id_rol, p.permiso, r.rol
                FROM permiso_rol pr
                JOIN permiso p ON pr.id_permiso = p.id_permiso
                JOIN rol r ON pr.id_rol = r.id_rol
                WHERE pr.id_permiso = :id_permiso AND pr.id_rol = :id_rol";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_permiso', $id_permiso, PDO::PARAM_INT);
        $stmt->bindParam(':id_rol', $id_rol, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
