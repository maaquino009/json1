<?php
include 'funciones.php';
$productos = leerProductos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ferretería Online</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Catálogo de Productos Ferreteros</h1>
<a href="agregar.php" class="boton">+ Agregar Producto</a>

<div class="contenedor">
<?php foreach ($productos as $producto): ?>
  <div class="tarjeta">
    <img src="<?= $producto['imagen'] ?>" alt="<?= $producto['nombre'] ?>">
    <h3><?= $producto['nombre'] ?></h3>
    <p><?= $producto['descripcion'] ?></p>
    <p><strong>Existencia:</strong> <?= $producto['existencia'] ?></p>
    <p><strong>Precio:</strong> Q<?= number_format($producto['precio'], 2) ?></p>
    <a href="editar.php?id=<?= $producto['id'] ?>" class="editar">Editar</a>
    <a href="eliminar.php?id=<?= $producto['id'] ?>" class="eliminar">Eliminar</a>
  </div>
<?php endforeach; ?>
</div>
</body>
</html>
