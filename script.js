document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll(".btn-agregar").forEach(boton => {
    boton.addEventListener("click", () => {
      const id = boton.dataset.id;
      const nombre = boton.dataset.nombre;
      const precio = boton.dataset.precio;
      const imagen = boton.dataset.imagen;

      if (!id || !nombre || !precio || !imagen) {
        alert(`❌ Error: Datos incompletos.\nID: ${id}\nNombre: ${nombre}\nPrecio: ${precio}\nImagen: ${imagen}`);
        return;
      }

      const url = `agregar_carrito.php?id=${encodeURIComponent(id)}&nombre=${encodeURIComponent(nombre)}&precio=${encodeURIComponent(precio)}&imagen=${encodeURIComponent(imagen)}`;

      fetch(url)
        .then(response => response.text())
        .then(data => {
          alert(data);
          window.location.href = 'carrito.php';
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error al agregar el producto');
        });
    });
  });
});
