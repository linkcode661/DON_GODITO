<?php
$conexion = new mysqli("localhost", "root", "", "don_godito");
if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}
?>
