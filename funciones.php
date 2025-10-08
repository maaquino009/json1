<?php
function leerProductos() {
    $archivo = 'productos.json';
    if (!file_exists($archivo)) {
        file_put_contents($archivo, '[]');
    }
    $datos = file_get_contents($archivo);
    return json_decode($datos, true);
}

function guardarProductos($productos) {
    file_put_contents('productos.json', json_encode($productos, JSON_PRETTY_PRINT));
}

function obtenerProductoPorId($id) {
    $productos = leerProductos();
    foreach ($productos as $p) {
        if ($p['id'] == $id) {
            return $p;
        }
    }
    return null;
}
?>
