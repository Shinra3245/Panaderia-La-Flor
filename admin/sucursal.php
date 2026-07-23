<?php
require_once(__DIR__ . '/conexion.php');

$db = new Database();
$conn = $db->conectar();

$sql = "SELECT id_sucursal, nombre FROM sucursales";
$stmt = $conn->prepare($sql);
$stmt->execute();
$sucursales_dropdown = $stmt->fetchAll(PDO::FETCH_ASSOC); // <- NUEVO NOMBRE
?>
