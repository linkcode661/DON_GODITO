<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nosotros - Panadería Don Godito</title>
  <link rel="stylesheet" href="style.css">
  <script src="script.js" defer></script>
</head>
<body>
  <!-- Barra superior -->
  <div class="top-bar">
    <div class="logo">
  <img src="images/logo.png" 
       alt="" 
       width="60" 
       style="vertical-align:middle; margin-right:8px;">
  Don Godito
</div>
    <div class="search-container">
      <input type="text" placeholder="Buscar aquí...">
      <button>🔍</button>
    </div>
    <div class="user-options">
      <a href="#">Actualizar</a>
      <a href="#">Mi Cuenta</a>
    </div>
  </div>

  <!-- Menú principal -->
  <nav class="main-nav">
    <ul>
      <li><a href="index.html">Inicio</a></li>
      <li><a href="productos.php">Productos</a></li>
      <li><a href="carrito.php">Carrito 🛒</a></li>
      <li><a href="contactos.php">Contacto</a></li>
      <li><a href="nosotros.php" class="active">Nosotros</a></li>
    </ul>
  </nav>

  <!-- Sección Nosotros -->
  <section class="nosotros" style="padding:40px 20px; text-align:center; max-width:900px; margin:auto;">
    <h2 style="color:#ff9900;">🥐 Sobre Nosotros</h2>
    <p style="margin-top:20px; line-height:1.8;">
      En <strong>Panadería Don Godito</strong>, nos dedicamos desde hace más de 42 años a ofrecer productos 
      de panadería, elaborados con ingredientes frescos y de la más alta calidad.
    </p>
    <p style="line-height:1.8;">
      Nuestra misión es llevar a cada hogar el sabor tradicional del pan artesanal, 
      combinando recetas familiares con técnicas modernas para garantizar un producto delicioso y saludable.
    </p>
    <p style="line-height:1.8;">
      Contamos con un equipo comprometido y apasionado por el arte de la panadería, 
      que trabaja día a día para brindar una atención cálida y personalizada a cada cliente.
    </p>

    <div style="margin-top:40px;">
      <h3 style="color:#ffcc66;">✨ Nuestra Visión</h3>
      <p>Ser reconocidos como la panadería líder en calidad, innovación y servicio en nuestra comunidad.</p>

      <h3 style="color:#ffcc66; margin-top:30px;">🎯 Nuestra Misión</h3>
      <p>Ofrecer productos de panadería, elaborados con amor, frescura y compromiso con la excelencia.</p>

      <h3 style="color:#ffcc66; margin-top:30px;">💡 Valores</h3>
      <p>Calidad, Honestidad, Compromiso, Respeto y Pasión por lo que hacemos.</p>
    </div>

    <div style="margin-top:40px;">
      <img src="images/panaderia_equipo.jpg" alt="Equipo de Panadería Don Godito" 
           style="width:100%; max-width:700px; border-radius:10px; box-shadow:0 0 15px rgba(255,153,0,0.4);">
    </div>
  </section>

  <!-- Pie de página -->
  <footer>
    <p>© 2025 Panadería Don Godito. Todos los derechos reservados.</p>
  </footer>
</body>
</html>
