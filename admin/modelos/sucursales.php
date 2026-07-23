<?php

require_once(__DIR__.'/../model.php');

class Sucursal extends Model {

    // Crear una nueva sucursal
    function crear($datos) {
        $this->conectar();
        $this->conn->beginTransaction();
        try {
            $sql = "INSERT INTO sucursales (nombre, direccion, telefono, imagen) 
                    VALUES (:nombre, :direccion, :telefono, :imagen)";
            $insertar = $this->conn->prepare($sql);
            $insertar->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $insertar->bindParam(':direccion', $datos['direccion'], PDO::PARAM_STR);
            $insertar->bindParam(':telefono', $datos['telefono'], PDO::PARAM_STR);
            $insertar->bindParam(':imagen', $datos['imagen'], PDO::PARAM_STR);
            $resultado = $insertar->execute();
            $this->conn->commit();
            return $resultado;

        } catch (PDOException $e) {
            $this->conn->rollBack();
            var_dump("Error en SQL: " . $e->getMessage());
            exit;
        }
    }

    // Modificar una sucursal existente
     function modificar($datos, $id_sucursal) {
        $this->conectar();
        $this->conn->beginTransaction();

        try {
            // Aseguramos que los campos estén siendo pasados correctamente
            $sql = "UPDATE sucursales 
                    SET nombre = :nombre, 
                        direccion = :direccion, 
                        telefono = :telefono, 
                        imagen = :imagen 
                    WHERE id_sucursal = :id_sucursal";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':direccion', $datos['direccion'], PDO::PARAM_STR);
            $stmt->bindParam(':telefono', $datos['telefono'], PDO::PARAM_STR);
            $stmt->bindParam(':imagen', $datos['imagen'], PDO::PARAM_STR);
            $stmt->bindParam(':id_sucursal', $id_sucursal, PDO::PARAM_INT);

            $resultado = $stmt->execute();

            $this->conn->commit();
            return $resultado;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al modificar la sucursal: " . $e->getMessage());
        }
    }

    // Eliminar una sucursal
    function eliminar($id) {
        if (!is_numeric($id)) {
            return false;
        }

        $this->conectar();
        $this->conn->beginTransaction();

        try {
            $sql = "DELETE FROM sucursales WHERE id_sucursal = :id_sucursal";
            $eliminar = $this->conn->prepare($sql);
            $eliminar->bindParam(':id_sucursal', $id, PDO::PARAM_INT);
            $eliminar->execute();
            $cantidad = $eliminar->rowCount();
            $this->conn->commit();
            return $cantidad;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception($e->getMessage());
        }
    }

    // Leer todas las sucursales
    function leer() {
    $sql = "SELECT id_sucursal, nombre, direccion, telefono, imagen FROM sucursales";
    $stmt = $this->conn->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);  // Asegúrate de que se estén devolviendo todos los campos
}


    // Leer una sucursal específica
    function leerUno($id) {
        $this->conectar();
        $datos = $this->conn->prepare("SELECT * FROM sucursales WHERE id_sucursal = :id_sucursal");
        $datos->bindParam(':id_sucursal', $id, PDO::PARAM_INT);
        $datos->execute();
        return $datos->fetch(PDO::FETCH_ASSOC);
    }
}
?>
