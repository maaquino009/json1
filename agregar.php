<?php
include 'funciones.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productos = leerProductos();
    $nuevo = [
        "id" => time(),
        "nombre" => $_POST['nombre'],
        "descripcion" => $_POST['descripcion'],
        "existencia" => (int)$_POST['existencia'],
        "precio" => (float)$_POST['precio'],
        "imagen" => "img/" . basename($_FILES['imagen']['name'])
    ];

    move_uploaded_file($_FILES['imagen']['tmp_name'], $nuevo['imagen']);
    $productos[] = $nuevo;
    guardarProductos($productos);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Agregar Producto</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Agregar Producto</h1>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <textarea name="descripcion" placeholder="Descripción" required></textarea>
    <input type="number" name="existencia" placeholder="Existencia" required>
    <input type="number" step="0.01" name="precio" placeholder="Precio (Q)" required>
    <input type="file" name="imagen" accept="image/*" required>
    <button type="submit">Guardar</button>
</form>
<a href="index.php" class="volver">← Volver</a>
</body>
</html>
