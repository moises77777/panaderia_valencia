@extends('layouts.app')

@section('titulo', 'Terminal de Ventas - Panadería Valencia')

@section('contenido')
<div class="max-w-6xl mx-auto">
    <h1 class="text-2xl md:text-4xl font-bold text-center mb-4 md:mb-8" style="color: #78350f;">Terminal de Ventas</h1>

    <!-- Paso 1: Nombre del cliente -->
    <div id="paso-cliente" class="card-crema rounded-lg p-4 md:p-8 mb-4 md:mb-6">
        <h2 class="text-xl md:text-2xl font-bold mb-3 md:mb-4" style="color: #78350f;">Paso 1: Ingresa tu nombre</h2>
        <div class="flex flex-col md:flex-row gap-3 md:gap-4">
            <input type="text" id="nombre-cliente" placeholder="Tu nombre completo" 
                   class="flex-1 px-3 py-2 md:px-4 md:py-3 rounded-lg input-cafe text-base md:text-lg">
            <button onclick="buscarOCrearCliente()" class="px-6 py-2 md:px-8 md:py-3 rounded-lg text-white font-bold btn-principal">
                Continuar
            </button>
        </div>
        <p class="text-xs md:text-sm mt-2" style="color: #92400e;">Ingresa tu nombre para comenzar tu compra</p>
    </div>

    <!-- Paso 2: Selección de productos -->
    <div id="paso-productos" class="hidden">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6">
            <!-- Lista de productos -->
            <div class="lg:col-span-2">
                <h2 class="text-xl md:text-2xl font-bold mb-3 md:mb-4" style="color: #78350f;">Productos Disponibles</h2>
                <div id="lista-productos" class="grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4">
                    <!-- Los productos se cargarán aquí -->
                </div>
            </div>

            <!-- Carrito -->
            <div class="lg:col-span-1">
                <div class="card-crema rounded-lg p-4 md:p-6 sticky top-4">
                    <h2 class="text-xl md:text-2xl font-bold mb-3 md:mb-4" style="color: #78350f;">Tu Carrito</h2>
                    <div id="carrito-items" class="space-y-2 md:space-y-3 mb-3 md:mb-4 max-h-64 md:max-h-96 overflow-y-auto">
                        <p class="text-center text-sm md:text-base" style="color: #92400e;">El carrito está vacío</p>
                    </div>
                    <div class="border-t-2 pt-3 md:pt-4" style="border-color: #92400e;">
                        <div class="flex justify-between text-lg md:text-xl font-bold mb-3 md:mb-4" style="color: #78350f;">
                            <span>Total:</span>
                            <span id="total-carrito">$0.00</span>
                        </div>
                        <button onclick="finalizarCompra()" id="btn-finalizar" disabled
                                class="w-full py-2 md:py-3 rounded-lg text-white font-bold btn-principal opacity-50 text-sm md:text-base">
                            Finalizar Compra
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Paso 3: Ticket de compra -->
    <div id="paso-ticket" class="hidden">
        <div class="card-crema rounded-lg p-8 max-w-2xl mx-auto">
            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold" style="color: #78350f;">¡Compra Exitosa!</h2>
            </div>
            <div id="ticket-contenido" class="bg-white p-6 rounded-lg border-2" style="border-color: #92400e;">
                <!-- El ticket se generará aquí -->
            </div>
            <div class="text-center mt-6">
                <button onclick="nuevaCompra()" class="px-8 py-3 rounded-lg text-white font-bold btn-principal">
                    Nueva Compra
                </button>
                <a href="/" class="block mt-4 hover:underline" style="color: #78350f;">Volver al inicio</a>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-principal {
        background: linear-gradient(135deg, #D9A441, #C68B2C);
        color: #fff;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        transition: background 0.3s ease;
    }
    .btn-principal:hover {
        background: linear-gradient(135deg, #C68B2C, #D9A441);
    }
    .input-cafe {
        border: 1px solid #e2e8f0;
        padding: 0.5rem 1rem;
        border-radius: 10px;
    }
    .card-crema {
        background-color: #FFF;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 1rem;
    }
</style>

<script>
let productos = [];
let carrito = [];
let clienteId = null;
let clienteNombre = '';

async function cargarProductos() {
    try {
        const response = await fetch('/api/productos');
        productos = await response.json();
        mostrarProductos();
    } catch (error) {
        console.error('Error cargando productos:', error);
        alert('Error al cargar los productos');
    }
}

function mostrarProductos() {
    const container = document.getElementById('lista-productos');
    container.innerHTML = productos.map(producto => `
        <div class="card-crema rounded-lg p-4">
            ${producto.imagen ? 
                `<img src="/storage/productos/${producto.imagen}" alt="${producto.nombre_pan}" class="w-full h-32 object-cover rounded-lg mb-2">` : 
                `<div class="text-4xl mb-2 text-center">${getEmojiPan(producto.nombre_pan)}</div>`
            }
            <h3 class="font-bold text-lg mb-1" style="color: #78350f;">${producto.nombre_pan}</h3>
            <p class="text-xl font-bold mb-2" style="color: #059669;">$${parseFloat(producto.precio).toFixed(2)}</p>
            <p class="text-sm mb-3" style="color: #92400e;">Stock: ${producto.stock_disponible}</p>
            <button onclick="agregarAlCarrito(${producto.id_pan})" 
                    ${producto.stock_disponible <= 0 ? 'disabled' : ''}
                    class="w-full py-2 rounded-lg text-white font-bold ${producto.stock_disponible > 0 ? 'btn-editar' : 'bg-gray-400'}">
                ${producto.stock_disponible > 0 ? 'Agregar' : 'Sin Stock'}
            </button>
        </div>
    `).join('');
}

function getEmojiPan(nombre) {
    return '';
}

async function buscarOCrearCliente() {
    const nombre = document.getElementById('nombre-cliente').value.trim();
    if (!nombre) {
        alert('Por favor ingresa tu nombre');
        return;
    }

    try {
        const response = await fetch('/api/clientes');
        const clientes = await response.json();
        const clienteExistente = clientes.find(c => c.nombre.toLowerCase() === nombre.toLowerCase());

        if (clienteExistente) {
            clienteId = clienteExistente.id_cliente;
            clienteNombre = clienteExistente.nombre;
        } else {
            const createResponse = await fetch('/api/clientes', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ nombre })
            });
            const nuevoCliente = await createResponse.json();
            clienteId = nuevoCliente.id_cliente;
            clienteNombre = nuevoCliente.nombre;
        }

        document.getElementById('paso-cliente').classList.add('hidden');
        document.getElementById('paso-productos').classList.remove('hidden');
        cargarProductos();
    } catch (error) {
        console.error('Error:', error);
        alert('Error al procesar el cliente');
    }
}

function agregarAlCarrito(idPan) {
    const producto = productos.find(p => p.id_pan === idPan);
    if (!producto) return;

    const itemExistente = carrito.find(item => item.id_pan === idPan);
    if (itemExistente) {
        if (itemExistente.cantidad < producto.stock_disponible) {
            itemExistente.cantidad++;
        } else {
            alert('No hay más stock disponible');
            return;
        }
    } else {
        carrito.push({
            id_pan: producto.id_pan,
            nombre_pan: producto.nombre_pan,
            precio: parseFloat(producto.precio),
            cantidad: 1,
            stock_max: producto.stock_disponible
        });
    }

    actualizarCarrito();
}

function actualizarCarrito() {
    const container = document.getElementById('carrito-items');
    const btnFinalizar = document.getElementById('btn-finalizar');

    if (carrito.length === 0) {
        container.innerHTML = '<p class="text-center" style="color: #92400e;">El carrito está vacío</p>';
        btnFinalizar.disabled = true;
        btnFinalizar.classList.add('opacity-50');
        document.getElementById('total-carrito').textContent = '$0.00';
        return;
    }

    container.innerHTML = carrito.map(item => `
        <div class="bg-white p-3 rounded-lg border" style="border-color: #92400e;">
            <div class="flex justify-between items-center mb-2">
                <span class="font-bold" style="color: #78350f;">${item.nombre_pan}</span>
                <button onclick="eliminarDelCarrito(${item.id_pan})" class="text-red-600 hover:text-red-800">
                    X
                </button>
            </div>
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <button onclick="cambiarCantidad(${item.id_pan}, -1)" 
                            class="w-8 h-8 rounded btn-eliminar text-white font-bold">−</button>
                    <span class="w-12 text-center font-bold">${item.cantidad}</span>
                    <button onclick="cambiarCantidad(${item.id_pan}, 1)" 
                            class="w-8 h-8 rounded btn-principal text-white font-bold">+</button>
                </div>
                <span class="font-bold" style="color: #059669;">$${(item.precio * item.cantidad).toFixed(2)}</span>
            </div>
        </div>
    `).join('');

    const total = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
    document.getElementById('total-carrito').textContent = `$${total.toFixed(2)}`;

    btnFinalizar.disabled = false;
    btnFinalizar.classList.remove('opacity-50');
}

function cambiarCantidad(idPan, cambio) {
    const item = carrito.find(i => i.id_pan === idPan);
    if (!item) return;

    const nuevaCantidad = item.cantidad + cambio;
    if (nuevaCantidad <= 0) {
        eliminarDelCarrito(idPan);
        return;
    }

    if (nuevaCantidad > item.stock_max) {
        alert('No hay más stock disponible');
        return;
    }

    item.cantidad = nuevaCantidad;
    actualizarCarrito();
}

function eliminarDelCarrito(idPan) {
    carrito = carrito.filter(item => item.id_pan !== idPan);
    actualizarCarrito();
}

async function finalizarCompra() {
    if (carrito.length === 0) {
        alert('El carrito está vacío');
        return;
    }

    const total = carrito.reduce((sum, item) => sum + (item.precio * item.cantidad), 0);
    const detalles = carrito.map(item => ({
        id_pan: item.id_pan,
        cantidad: item.cantidad,
        precio_unitario: item.precio
    }));

    try {
        const response = await fetch('/api/ventas-publico', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                id_cliente: clienteId,
                fecha_venta: new Date().toISOString().split('T')[0],
                total_venta: total,
                detalles: detalles
            })
        });

        if (response.ok) {
            const venta = await response.json();
            mostrarTicket(venta);
        } else {
            alert('Error al procesar la venta');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al finalizar la compra');
    }
}

function mostrarTicket(venta) {
    const container = document.getElementById('ticket-contenido');
    const fecha = new Date().toLocaleString('es-MX');
    
    container.innerHTML = `
        <div class="text-center mb-4">
            <h3 class="text-2xl font-bold" style="color: #78350f;">Panadería Valencia</h3>
            <p class="text-sm" style="color: #92400e;">Ticket de Compra</p>
        </div>
        <div class="mb-4">
            <p><strong>Cliente:</strong> ${clienteNombre}</p>
            <p><strong>Fecha:</strong> ${fecha}</p>
            <p><strong>Ticket #:</strong> ${venta.id_venta}</p>
        </div>
        <div class="border-t-2 border-b-2 py-3 mb-3" style="border-color: #92400e;">
            ${carrito.map(item => `
                <div class="flex justify-between mb-2">
                    <span>${item.nombre_pan} x${item.cantidad}</span>
                    <span>$${(item.precio * item.cantidad).toFixed(2)}</span>
                </div>
            `).join('')}
        </div>
        <div class="text-xl font-bold text-right" style="color: #78350f;">
            Total: $${venta.total_venta}
        </div>
        <div class="text-center mt-4 text-sm" style="color: #92400e;">
            ¡Gracias por su compra!
        </div>
    `;

    document.getElementById('paso-productos').classList.add('hidden');
    document.getElementById('paso-ticket').classList.remove('hidden');
}

function nuevaCompra() {
    carrito = [];
    clienteId = null;
    clienteNombre = '';
    document.getElementById('nombre-cliente').value = '';
    document.getElementById('paso-ticket').classList.add('hidden');
    document.getElementById('paso-cliente').classList.remove('hidden');
}
</script>
@endsection
