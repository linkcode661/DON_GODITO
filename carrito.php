<?php
session_start();
include 'conexion.php';

if (!isset($_SESSION['carrito'])) {
  $_SESSION['carrito'] = [];
}

// Eliminar producto
if (isset($_GET['eliminar'])) {
  $i = intval($_GET['eliminar']);
  if (isset($_SESSION['carrito'][$i])) {
    unset($_SESSION['carrito'][$i]);
    $_SESSION['carrito'] = array_values($_SESSION['carrito']);
  }
}

// Vaciar carrito
if (isset($_GET['vaciar'])) {
  $_SESSION['carrito'] = [];
  echo "<script>alert('Carrito vaciado correctamente');</script>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Carrito - Panadería Don Godito</title>
  <link rel="stylesheet" href="style.css">
  <style>
    body {
      background: #111;
      color: #fff;
      font-family: 'Poppins', sans-serif;
    }

    .carrito {
      padding: 40px 20px;
      text-align: center;
    }

    table {
      width: 90%;
      max-width: 900px;
      margin: 0 auto;
      border-collapse: collapse;
      background: #1c1c1c;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(255,153,0,0.3);
    }

    th {
      background: #ff9900;
      color: #000;
      padding: 12px;
    }

    td {
      padding: 12px;
      border-bottom: 1px solid #333;
    }

    td img {
      width: 80px;
      height: 80px;
      border-radius: 8px;
      object-fit: cover;
    }

    .boton-eliminar {
      background: #ff3300;
      padding: 7px 14px;
      border-radius: 6px;
      color: #fff;
      text-decoration: none;
      font-weight: bold;
      transition: 0.3s;
    }

    .boton-eliminar:hover {
      background: #ff6600;
    }

    .boton-vaciar {
      margin-top: 20px;
      display: inline-block;
      background: transparent;
      border: 1px solid #ff9900;
      color: #ff9900;
      padding: 10px 20px;
      border-radius: 8px;
      font-weight: bold;
      text-decoration: none;
      transition: 0.3s;
    }

    .boton-vaciar:hover {
      background: #ff9900;
      color: #000;
    }

    .total {
      font-size: 22px;
      color: #ffcc66;
      margin-top: 25px;
    }

    /* --- SECCIÓN DE PAGO --- */
    .pago {
      background: #1c1c1c;
      padding: 30px;
      border-radius: 12px;
      margin: 40px auto;
      width: 90%;
      max-width: 700px;
      box-shadow: 0 0 15px rgba(255,153,0,0.2);
    }

    .pago h3 {
      color: #ff9900;
      margin-bottom: 15px;
    }

    .metodo {
      margin: 15px 0;
      text-align: left;
    }

    .metodo label {
      display: block;
      margin: 8px 0;
      font-size: 16px;
      cursor: pointer;
    }

    .qr-pago {
      display: none;
      margin-top: 20px;
    }

    .qr-pago img {
      width: 200px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(255,153,0,0.4);
    }

    .resumen {
      display: none;
      background: #222;
      padding: 20px;
      border-radius: 10px;
      margin-top: 20px;
      text-align: left;
    }

    .boton-pagar {
      background: #ff9900;
      color: #000;
      font-weight: bold;
      border: none;
      padding: 12px 25px;
      border-radius: 8px;
      margin-top: 20px;
      cursor: pointer;
      transition: 0.3s;
    }

    .boton-pagar:hover {
      background: #ffcc33;
    }
  </style>
</head>
<body>

  <div class="top-bar">
    <div class="logo" style="display: flex; align-items: center;">
      <img src="images/logo.png" width="60" height="60" alt="logo">
      <span style="margin-left: 10px;">Panadería Don Godito</span>
    </div>
  </div>

  <nav class="main-nav">
    <ul>
      <li><a href="index.html">Inicio</a></li>
      <li><a href="productos.php">Productos</a></li>
      <li><a href="carrito.php" class="active">Carrito 🛒</a></li>
      <li><a href="contactos.php">Contacto</a></li>
      <li><a href="nosotros.php">Nosotros</a></li>
    </ul>
  </nav>

  <section class="carrito">
    <h2>🛍 Tu Carrito</h2>

    <?php if (!empty($_SESSION['carrito'])) { ?>
      <table>
        <thead>
          <tr>
            <th>Imagen</th>
            <th>Producto</th>
            <th>Precio</th>
            <th>Eliminar</th>
          </tr>
        </thead>
        <tbody>
        <?php 
          $total = 0;
          foreach ($_SESSION['carrito'] as $index => $p) {
            $total += $p['precio'];
        ?>
          <tr>
            <td><img src="<?php echo $p['imagen']; ?>" alt="<?php echo $p['nombre']; ?>"></td>
            <td><?php echo $p['nombre']; ?></td>
            <td>S/. <?php echo number_format($p['precio'], 2); ?></td>
            <td><a href="carrito.php?eliminar=<?php echo $index; ?>" class="boton-eliminar">Eliminar</a></td>
          </tr>
        <?php } ?>
        </tbody>
      </table>

      <div class="total">Total a pagar: <strong>S/. <?php echo number_format($total, 2); ?></strong></div>
      <a href="carrito.php?vaciar=1" class="boton-vaciar">🧹 Vaciar Carrito</a>

      <!-- Sección de Pago -->
      <div class="pago">
        <h3>💳 Selecciona tu método de pago</h3>
        <form id="form-pago" onsubmit="return pagar();">
          <div class="metodo">
            <label><input type="radio" name="metodo" value="yape"> Pagar con 💜 Yape</label>
            <label><input type="radio" name="metodo" value="plin"> Pagar con 💚 Plin</label>
            <label><input type="radio" name="metodo" value="efectivo"> Pago al recibir 💵</label>
          </div>

          <div id="qr-yape" class="qr-pago">
            <p>Escanea con Yape:</p>
            <img src="images/YAPE.jpg" alt="QR Yape">
            <p><small>Número: 929 050 239</small></p>
          </div>

          <div id="qr-plin" class="qr-pago">
            <p>Escanea con Plin:</p>
            <img src="images/PLIN.jpg" alt="QR Plin">
            <p><small>Número: 912 798 469</small></p>
          </div>

          <button type="submit" class="boton-pagar">💰 Pagar Ahora</button>

          <div id="resumen" class="resumen"></div>
        </form>
      </div>
    <?php } else { ?>
      <p>Tu carrito está vacío 🛒</p>
    <?php } ?>
  </section>

  <footer>
    <p>© 2025 Panadería Don Godito. Todos los derechos reservados.</p>
  </footer>

  <script>
    const radios = document.querySelectorAll('input[name="metodo"]');
    const yape = document.getElementById('qr-yape');
    const plin = document.getElementById('qr-plin');
    const resumen = document.getElementById('resumen');

    radios.forEach(r => {
      r.addEventListener('change', () => {
        yape.style.display = (r.value === 'yape') ? 'block' : 'none';
        plin.style.display = (r.value === 'plin') ? 'block' : 'none';
      });
    });

    function pagar() {
      const metodo = document.querySelector('input[name="metodo"]:checked');
      if (!metodo) {
        alert('Selecciona un método de pago antes de continuar.');
        return false;
      }

      const total = "<?php echo number_format($total, 2); ?>";
      resumen.innerHTML = `
        <h3>✅ Pedido confirmado</h3>
        <p><strong>Método de pago:</strong> ${metodo.value.toUpperCase()}</p>
        <p><strong>Total pagado:</strong> S/. ${total}</p>
        <p>Gracias por tu compra. Tu pedido será procesado en breve. 🥖</p>
      `;
      resumen.style.display = 'block';
      return false;
    }
  </script>
</body>
</html>
