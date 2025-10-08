<?php
include 'funciones.php';
$id = $_GET['id'];
$producto = obtenerProductoPorId($id);

if (!$producto) {
    die("Producto no encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productos = leerProductos();
    foreach ($productos as &$p) {
        if ($p['id'] == $id) {
            $p['nombre'] = $_POST['nombre'];
            $p['descripcion'] = $_POST['descripcion'];
            $p['existencia'] = (int)$_POST['existencia'];
            $p['precio'] = (float)$_POST['precio'];
            if (!empty($_FILES['imagen']['name'])) {
                $p['imagen'] = "img/" . basename($_FILES['imagen']['name']);
                move_uploaded_file($_FILES['imagen']['tmp_name'], $p['imagen']);
            }
            break;
        }
    }
    guardarProductos($productos);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Producto</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Editar Producto</h1>
<form method="post" enctype="multipart/form-data">
    <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required>
    <textarea name="descripcion" required><?= $producto['descripcion'] ?></textarea>
    <input type="number" name="existencia" value="<?= $producto['existencia'] ?>" required>
    <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required>
    <p>Imagen actual:</p>
    <img src="<?= $producto['imagen'] ?>" width="120">
    <input type="file" name="imagen" accept="image/*">
    <button type="submit">Actualizar</button>
</form>
<a href="index.php" class="volver">← Volver</a>
</body>
</html>
