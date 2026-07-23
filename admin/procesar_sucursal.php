<?php
session_start();
if (isset($_POST['sucursal']) && !empty($_POST['sucursal'])) {
    $_SESSION['sucursal_id'] = $_POST['sucursal']; 
}
header("Location: panaderia.php");
exit();
?>
