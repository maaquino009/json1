<?php
include 'funciones.php';
$id = $_GET['id'];
$productos = leerProductos();

$nuevos = array_filter($productos, fn($p) => $p['id'] != $id);
guardarProductos(array_values($nuevos));

header("Location: index.php");
exit;
?>
