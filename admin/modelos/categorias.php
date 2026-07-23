<?php
require_once(__DIR__ . '/../conexion.php');

class Categoria {
    private $conn;
    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }    public function crear($datos) {
        try {
            $sql = "INSERT INTO categoria (nombre, descripcion) VALUES (:nombre, :descripcion)";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
            return $stmt->execute();
        } catch (PDOException $e) {
            die("Error al insertar categoría: " . $e->getMessage());
        }
    }
    public function leer() {
        try {
            $sql = "SELECT * FROM categoria ORDER BY id_categoria ASC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener categorías: " . $e->getMessage());
        }
    }
    public function leerUno($id) {
        try {
            $sql = "SELECT * FROM categoria WHERE id_categoria = :id_categoria";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_categoria', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error al obtener la categoría: " . $e->getMessage());
        }
    }
    public function modificar($datos, $id) {
        try {
            $sql = "UPDATE categoria SET nombre = :nombre, descripcion = :descripcion WHERE id_categoria = :id_categoria";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
            $stmt->bindParam(':descripcion', $datos['descripcion'], PDO::PARAM_STR);
            $stmt->bindParam(':id_categoria', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            die("Error al modificar categoría: " . $e->getMessage());
        }
    }
    public function eliminar($id) {
        if (!is_numeric($id)) {
            return false;
        }
    
        try {
            $sql = "DELETE FROM categoria WHERE id_categoria = :id_categoria";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id_categoria', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount(); 
        } catch (PDOException $e) {
            die("Error al eliminar la categoría: " . $e->getMessage());
        }
    }
    
    
    
}
?>
