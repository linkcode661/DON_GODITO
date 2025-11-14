<?php
session_start();

// ✅ Evita errores por espacios o codificación
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$nombre = isset($_GET['nombre']) ? urldecode(trim($_GET['nombre'])) : '';
$precio = isset($_GET['precio']) ? floatval($_GET['precio']) : 0;
$imagen = isset($_GET['imagen']) ? urldecode(trim($_GET['imagen'])) : '';

// 🔍 Depuración opcional (puedes eliminar estas 2 líneas después de probar)
if (isset($_GET)) {
    error_log(print_r($_GET, true));
}

// ✅ Validar datos
if ($id <= 0 || empty($nombre) || $precio <= 0 || empty($imagen)) {
    echo "❌ Error: Datos incompletos.<br>ID: $id<br>Nombre: $nombre<br>Precio: $precio<br>Imagen: $imagen";
    exit;
}

// ✅ Crear el carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// ✅ Agregar el producto
$producto = [
    'id' => $id,
    'nombre' => $nombre,
    'precio' => $precio,
    'imagen' => $imagen
];

$_SESSION['carrito'][] = $producto;

// ✅ Guardar la sesión
session_write_close();

// ✅ Responder al navegador
echo "✅ Producto agregado correctamente al carrito.";
?>
