<?php

require_once(__DIR__.'/../model.php');

class Producto extends Model {

    function crear($datos) {
        $this->conectar();
        $this->conn->beginTransaction();
        try {
            $sql = "INSERT INTO productos (nombre, descripcion, precio, id_categoria, imagen) 
                    VALUES (:nombre, :descripcion, :precio, :id_categoria, :imagen)";
            $insertar = $this->conn->prepare($sql);
            $insertar->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $insertar->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
            $insertar->bindParam(':precio', $datos['precio'], PDO::PARAM_STR);
            $insertar->bindParam(':id_categoria', $datos['id_categoria'], PDO::PARAM_INT);
            $insertar->bindParam(':imagen', $datos['imagen'], PDO::PARAM_STR);
            $resultado = $insertar->execute();
            $this->conn->commit();
            echo "<pre>";
            echo "Resultado de la ejecución:\n";
            var_dump($resultado);
            echo "</pre>";
    
            return $resultado;
    
        } catch (PDOException $e) {
            $this->conn->rollBack();
            var_dump("Error en SQL: " . $e->getMessage());
            exit;
        }
    }
    function modificar($datos, $id) {
    $this->conectar();
    $this->conn->beginTransaction();
    try {
        
        if (empty($datos['id_categoria']) || !is_numeric($datos['id_categoria'])) {
            throw new Exception("Error: Debes seleccionar una categoría válida");
        }

        
        $sqlCategoria = "SELECT id_categoria FROM categoria WHERE id_categoria = :id_categoria";
        $stmtCategoria = $this->conn->prepare($sqlCategoria);
        $stmtCategoria->bindParam(':id_categoria', $datos['id_categoria'], PDO::PARAM_INT);
        $stmtCategoria->execute();

        if ($stmtCategoria->rowCount() == 0) {
            throw new Exception("Error: La categoría seleccionada no existe.");
        }

        $sql = "UPDATE productos 
                SET nombre = :nombre, 
                    descripcion = :descripcion, 
                    precio = :precio, 
                    id_categoria = :id_categoria";
        
        if (!empty($datos['imagen'])) {
            $sql .= ", imagen = :imagen";
        }

        $sql .= " WHERE id_producto = :id_producto";

        $actualizar = $this->conn->prepare($sql);
        $actualizar->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $actualizar->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
        $actualizar->bindParam(':precio', $datos['precio'], PDO::PARAM_STR);
        $actualizar->bindParam(':id_categoria', $datos['id_categoria'], PDO::PARAM_INT);
        $actualizar->bindParam(':id_producto', $id, PDO::PARAM_INT);

        if (!empty($datos['imagen'])) {
            $actualizar->bindParam(':imagen', $datos['imagen'], PDO::PARAM_STR);
        }

        $resultado = $actualizar->execute();
        $this->conn->commit();
        return $resultado;
    } catch (Exception $e) {
        $this->conn->rollback();
        throw new Exception($e->getMessage());
    }
}


    function eliminar($id) {
        if (!is_numeric($id)) {
            return false;
        }
        $this->conectar();
        $this->conn->beginTransaction();
        try {
            $sql = "DELETE FROM productos WHERE id_producto = :id_producto";
            $eliminar = $this->conn->prepare($sql);
            $eliminar->bindParam(':id_producto', $id, PDO::PARAM_INT);
            $eliminar->execute();
            $cantidad = $eliminar->rowCount();
            $this->conn->commit();
            return $cantidad;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception($e->getMessage());
        }
    }
    function leer() {
        $this->conectar();
        $sql = "SELECT p.*, c.nombre AS categoria 
                FROM productos p 
                LEFT JOIN categoria c ON p.id_categoria = c.id_categoria 
                ORDER BY p.id_producto";
        $datos = $this->conn->prepare($sql);
        $datos->execute();
        return $datos->fetchAll(PDO::FETCH_ASSOC);
    }
    function leerUno($id) {
        $this->conectar();
        $datos = $this->conn->prepare("SELECT * FROM productos WHERE id_producto = :id_producto");
        $datos->bindParam(':id_producto', $id, PDO::PARAM_INT);
        $datos->execute();
        return $datos->fetch(PDO::FETCH_ASSOC);
    }
}
?>
