
let carrito = JSON.parse(localStorage.getItem('carrito')) || [];


function actualizarContador() {
  const contador = document.getElementById('cartCount');
  if (contador) {
    const total = carrito.reduce((acc, p) => acc + p.cantidad, 0);
    contador.textContent = total;
  }
}


function guardarCarrito() {
  localStorage.setItem('carrito', JSON.stringify(carrito));
  actualizarContador();
}


document.querySelectorAll('.btn-agregar').forEach(btn => {
  btn.addEventListener('click', () => {
    const nombre = btn.getAttribute('data-nombre');
    const precio = parseFloat(btn.getAttribute('data-precio'));
    const existente = carrito.find(p => p.nombre === nombre);
    if (existente) existente.cantidad++;
    else carrito.push({ nombre, precio, cantidad: 1 });
    guardarCarrito();
    alert(`✅ ${nombre} agregado al carrito`);
  });
});


const contenedor = document.getElementById('carrito-contenedor');
if (contenedor) {
  const totalTexto = document.getElementById('total');
  const vaciarBtn = document.getElementById('vaciar');

  function renderCarrito() {
    contenedor.innerHTML = '';
    if (carrito.length === 0) {
      contenedor.innerHTML = '<p>Tu carrito está vacío ☕</p>';
      totalTexto.textContent = 'Total: $0';
      return;
    }

    let total = 0;
    carrito.forEach((p, index) => {
      const div = document.createElement('div');
      div.classList.add('producto');
      div.innerHTML = `
        <p>${p.nombre} - $${p.precio} x ${p.cantidad}</p>
        <button class="eliminar" data-index="${index}">❌</button>
      `;
      contenedor.appendChild(div);
      total += p.precio * p.cantidad;
    });

    totalTexto.textContent = `Total: $${total}`;
  }

  contenedor.addEventListener('click', e => {
    if (e.target.classList.contains('eliminar')) {
      const i = e.target.dataset.index;
      carrito.splice(i, 1);
      guardarCarrito();
      renderCarrito();
    }
  });

  vaciarBtn.addEventListener('click', () => {
    carrito = [];
    guardarCarrito();
    renderCarrito();
  });

  renderCarrito();
}


actualizarContador();