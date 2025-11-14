<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// Al hacer clic en Agregar
if (isset($_POST['agregar'])) {
    $nombre = $_POST['nombre'] ?? '';
    $precio = $_POST['precio'] ?? 0;
    $imagen = $_POST['imagen'] ?? '';

    if (!empty($nombre) && $precio > 0 && !empty($imagen)) {
        $_SESSION['carrito'][] = [
            'nombre' => $nombre,
            'precio' => $precio,
            'imagen' => "images/" . $imagen
        ];
        echo "<script>alert('✅ Producto agregado correctamente.');</script>";
    } else {
        echo "<script>alert('❌ Error: Datos incompletos.');</script>";
    }
}

$query = "SELECT * FROM productos";
$resultado = $conexion->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Panadería Don Godito</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Encabezado -->
<div class="top-bar">
    <div class="logo" style="display: flex; align-items: center;">
        <img src="images/logo.png" alt="logo" width="60" height="60">
        <span>Panadería Don Godito</span>
    </div>
    <div class="user-options">
        <a href="#">Actualizar</a>
        <a href="#">Mi Cuenta</a>
    </div>
</div>

<!-- Navegación -->
<nav class="main-nav">
    <ul>
        <li><a href="index.html">Inicio</a></li>
        <li><a href="productos.php" class="active">Productos</a></li>
        <li><a href="carrito.php">Carrito 🛒</a></li>
        <li><a href="contactos.php">Contacto</a></li>
        <li><a href="nosotros.php">Nosotros</a></li>
    </ul>
</nav>

<!-- Catálogo -->
<section class="productos">
    <h2>Productos Destacados</h2>
    <div class="grid">
        <?php while ($fila = $resultado->fetch_assoc()) { ?>
            <div class="card">
                <img src="images/<?php echo htmlspecialchars($fila['imagen']); ?>" alt="<?php echo htmlspecialchars($fila['nombre']); ?>">
                <h3><?php echo htmlspecialchars($fila['nombre']); ?></h3>
                <p><?php echo 'S/. ' . number_format($fila['precio'], 2); ?></p>

                <form method="POST" action="productos.php">
                    <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($fila['nombre']); ?>">
                    <input type="hidden" name="precio" value="<?php echo htmlspecialchars($fila['precio']); ?>">
                    <input type="hidden" name="imagen" value="<?php echo htmlspecialchars($fila['imagen']); ?>">
                    <button type="submit" name="agregar" class="boton-agregar">Agregar</button>
                </form>
            </div>
        <?php } ?>
    </div>
</section>

<footer>
    <p>© 2025 Panadería Don Godito. Todos los derechos reservados.</p>
</footer>

</body>
</html>
