document.addEventListener("DOMContentLoaded", () => {
    const contenedor = document.getElementById("contenedor-carrito");
    const vaciarBtn = document.getElementById("vaciar-carrito");
    const totalGeneral = document.getElementById("total-general");
    const iconoSpan = document.querySelector(".icono-carrito span");

    let carrito = JSON.parse(localStorage.getItem("carrito")) || [];

    // Asegurar cantidad mínima 1
    carrito.forEach(p => {
        if (!p.cantidad || p.cantidad < 1) p.cantidad = 1;
    });

    function guardarCarrito() {
        localStorage.setItem("carrito", JSON.stringify(carrito));
    }

    function actualizarContador() {
        const total = carrito.reduce((acc, p) => acc + p.cantidad, 0);
        if (iconoSpan) iconoSpan.textContent = total;
    }

    function calcularTotal() {
        if (!totalGeneral) return;
        const total = carrito.reduce((acc, p) => acc + p.precio * p.cantidad, 0);
        totalGeneral.textContent = `Total: $${total.toFixed(2)}`;
    }

    function mostrarMensaje(texto) {
        const mensaje = document.createElement("div");
        mensaje.className = "mensaje-carrito mostrar";
        mensaje.textContent = texto;
        document.body.appendChild(mensaje);
        setTimeout(() => {
            mensaje.classList.remove("mostrar");
            mensaje.remove();
        }, 2000);
    }

    function mostrarCarrito() {
        if (!contenedor) return;

        contenedor.innerHTML = "";

        if (carrito.length === 0) {
            contenedor.innerHTML = `<div class="producto vacio"><p>Tu carrito está vacío.</p></div>`;
            if (vaciarBtn) vaciarBtn.style.display = "none";
            if (totalGeneral) totalGeneral.textContent = "";
            return;
        }

        if (vaciarBtn) vaciarBtn.style.display = "inline-block";

        carrito.forEach(producto => {
            const div = document.createElement("div");
            div.className = "producto";
            div.innerHTML = `
                <img src="img/${producto.imagen}" alt="${producto.nombre}">
                <h2>${producto.nombre}</h2>
                <p class="descripcion">${producto.descripcion || ""}</p>
                <p class="precio">Precio unitario: $${producto.precio.toFixed(2)}</p>
                <label for="cantidad-${producto.id}" style="color:#cce0ff;">Cantidad:</label>
                <input type="number" min="1" value="${producto.cantidad}" id="cantidad-${producto.id}">
                <p class="precio">Subtotal: $${(producto.precio * producto.cantidad).toFixed(2)}</p>
                <button class="btn btn-eliminar">Eliminar</button>
            `;
            contenedor.appendChild(div);

            // Eliminar producto
            div.querySelector(".btn-eliminar").addEventListener("click", () => {
                carrito = carrito.filter(p => p.id !== producto.id);
                guardarCarrito();
                mostrarCarrito();
                actualizarContador();
                mostrarMensaje(`Producto eliminado: ${producto.nombre}`);
            });

            // Modificar cantidad
            const inputCantidad = div.querySelector(`#cantidad-${producto.id}`);
            inputCantidad.addEventListener("change", (e) => {
                const nuevaCantidad = parseInt(e.target.value);
                if (nuevaCantidad >= 1) {
                    producto.cantidad = nuevaCantidad;
                    guardarCarrito();
                    mostrarCarrito();
                    actualizarContador();
                }
            });
        });

        calcularTotal();
        actualizarContador();
    }

    // Vaciar carrito
    if (vaciarBtn) {
        vaciarBtn.addEventListener("click", () => {
            if (carrito.length === 0) return;
            carrito = [];
            guardarCarrito();
            mostrarCarrito();
            actualizarContador();
            mostrarMensaje("Carrito vaciado");
        });
    }

    // Agregar productos desde botones
    function inicializarBotonesComprar() {
        const botonesComprar = document.querySelectorAll(".btn-comprar");
        botonesComprar.forEach(btn => {
            btn.addEventListener("click", () => {
                const id = btn.dataset.id;
                const nombre = btn.dataset.nombre;
                const precio = parseFloat(btn.dataset.precio);
                const imagen = btn.dataset.imagen;
                const descripcion = btn.dataset.descripcion;

                const productoExistente = carrito.find(p => p.id === id);
                if (productoExistente) {
                    productoExistente.cantidad += 1;
                    mostrarMensaje(`Agregado al carrito: ${productoExistente.nombre} (Cantidad +1)`);
                } else {
                    carrito.push({ id, nombre, precio, imagen, descripcion, cantidad: 1 });
                    mostrarMensaje(`Producto agregado: ${nombre}`);
                }

                guardarCarrito();
                mostrarCarrito();
                actualizarContador();
            });
        });
    }

    inicializarBotonesComprar();
    mostrarCarrito();
});
