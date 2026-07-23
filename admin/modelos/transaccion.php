<?php
require_once(__DIR__ . '/../model.php');

class Transaccion extends Model {

    function crear($datos) {
    $this->conectar();
    $this->conn->beginTransaction();
    try {
        $sql = "SELECT COUNT(*) FROM cliente WHERE id_cliente = :id_cliente"; 
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_cliente', $datos['id_cliente'], PDO::PARAM_INT);
        $stmt->execute();
        $clienteExiste = $stmt->fetchColumn();

        if ($clienteExiste == 0) {
            throw new Exception("El cliente seleccionado no existe.");
        }
        $sql = "INSERT INTO transaccion (id_empleado, id_sucursal, fecha, id_cliente) 
                VALUES (:id_empleado, :id_sucursal, :fecha, :id_cliente)";
        $insertar = $this->conn->prepare($sql);
        $insertar->bindParam(':id_empleado', $datos['id_empleado'], PDO::PARAM_INT);
        $insertar->bindParam(':id_sucursal', $datos['id_sucursal'], PDO::PARAM_INT);
        $insertar->bindParam(':fecha', $datos['fecha'], PDO::PARAM_STR);
        $insertar->bindParam(':id_cliente', $datos['id_cliente'], PDO::PARAM_INT); 
        $insertar->execute();
        $id_transaccion = $this->conn->lastInsertId();
        $this->conn->commit();
        return $id_transaccion;

    } catch (PDOException $e) {
        $this->conn->rollback();
        throw new Exception("Error al crear la transacción: " . $e->getMessage());
    }
}

    function modificar($datos, $id) {
        $this->conectar();
        $this->conn->beginTransaction();
        try {
            $sql = "UPDATE transaccion 
                    SET id_empleado = :id_empleado, 
                        id_sucursal = :id_sucursal, 
                        fecha = :fecha,
                        id_cliente = :id_cliente
                    WHERE id_transaccion = :id_transaccion";
            $actualizar = $this->conn->prepare($sql);
            $actualizar->bindParam(':id_empleado', $datos['id_empleado'], PDO::PARAM_INT);
            $actualizar->bindParam(':id_sucursal', $datos['id_sucursal'], PDO::PARAM_INT);
            $actualizar->bindParam(':fecha', $datos['fecha'], PDO::PARAM_STR);
            $actualizar->bindParam(':id_transaccion', $id, PDO::PARAM_INT);
            $actualizar->bindParam(':id_cliente', $datos['id_cliente'], PDO::PARAM_INT);
            $actualizar->execute();
            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception($e->getMessage());
        }
        return false;
    }

    function eliminar($id) {
        $this->conectar();
        $this->conn->beginTransaction();
        try {
            $sql = "DELETE FROM transaccion_detalle WHERE id_transaccion = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $sql = "DELETE FROM transaccion WHERE id_transaccion = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            $this->conn->rollback();
            throw new Exception("Error al eliminar la transacción: " . $e->getMessage());
        }
    }

    function leer() {
        $this->conectar();
        $sql = "SELECT 
                t.id_transaccion,
                t.fecha,
                e.nombre AS empleado, 
                u.nombre AS cliente,  
                s.nombre AS sucursal,
                SUM(td.cantidad) AS total_productos,
                SUM(td.cantidad * p.precio) AS total_precio
            FROM transaccion t
            JOIN empleado emp ON t.id_empleado = emp.id_empleado
            JOIN usuario e ON emp.id_usuario = e.id_usuario  
            JOIN sucursales s ON t.id_sucursal = s.id_sucursal
            LEFT JOIN cliente c ON t.id_cliente = c.id_cliente  
            LEFT JOIN usuario u ON c.id_usuario = u.id_usuario  
            LEFT JOIN transaccion_detalle td ON t.id_transaccion = td.id_transaccion
            LEFT JOIN productos p ON td.id_producto = p.id_producto
            GROUP BY 
                t.id_transaccion, t.fecha, e.nombre, u.nombre, s.nombre  
            ORDER BY t.id_transaccion ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function leerUno($id) {
        $this->conectar();
        $sql = "SELECT * FROM transaccion WHERE id_transaccion = :id_transaccion";
        $datos = $this->conn->prepare($sql);
        $datos->bindParam(':id_transaccion', $id, PDO::PARAM_INT);
        $datos->execute();
        return $datos->fetch(PDO::FETCH_ASSOC);
    }

    function leerEmpleados() {
        $this->conectar();
        $sql = "SELECT e.id_empleado, u.nombre AS empleado
                FROM empleado e
                JOIN usuario u ON e.id_usuario = u.id_usuario
                ORDER BY u.nombre";  
        $datos = $this->conn->prepare($sql);
        $datos->execute();
        return $datos->fetchAll(PDO::FETCH_ASSOC);
    }

    function leerSucursales() {
        $this->conectar();
        $sql = "SELECT id_sucursal, nombre FROM sucursales ORDER BY nombre";
        $datos = $this->conn->prepare($sql);
        $datos->execute();
        return $datos->fetchAll(PDO::FETCH_ASSOC);
    }

    function leerClientes() {
        $this->conectar();
        $sql = "SELECT c.id_cliente, u.nombre AS cliente
        FROM usuario u
        INNER JOIN cliente c ON u.id_usuario = c.id_usuario";  
        $datos = $this->conn->prepare($sql);
        $datos->execute();
        return $datos->fetchAll(PDO::FETCH_ASSOC);
    }

    function leerDetalleTransaccion($id_transaccion) {
        $this->conectar();
        $sql = "SELECT td.*, p.nombre AS producto, p.precio 
                FROM transaccion_detalle td
                JOIN productos p ON td.id_producto = p.id_producto
                WHERE td.id_transaccion = :id_transaccion";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_transaccion', $id_transaccion, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function leerProductos() {
        $this->conectar();
        $sql = "SELECT id_producto, nombre, precio FROM productos ORDER BY nombre"; 
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    function insertarDetalle($id_transaccion, $id_producto, $cantidad) {
        $this->conectar();
        $sql = "INSERT INTO transaccion_detalle (id_transaccion, id_producto, cantidad) 
                VALUES (:id_transaccion, :id_producto, :cantidad)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id_transaccion', $id_transaccion, PDO::PARAM_INT);
        $stmt->bindParam(':id_producto', $id_producto, PDO::PARAM_INT);
        $stmt->bindParam(':cantidad', $cantidad, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
