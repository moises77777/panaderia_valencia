@extends('layouts.app')

@section('titulo', 'Pedidos - Panadería Valencia')

@section('contenido')
<div class="max-w-7xl mx-auto">
    <div class="mb-4">
        <a href="/admin" class="inline-flex items-center px-4 py-2 rounded-lg text-white font-bold btn-editar hover:opacity-90 transition">
            ← Volver al Panel
        </a>
    </div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-4xl font-bold" style="color: #78350f;">Pedidos</h1>
        <button onclick="abrirModal()" class="px-6 py-3 rounded-lg text-white font-bold btn-principal">
            + Nuevo Pedido
        </button>
    </div>

    <div class="card-crema rounded-lg p-6 mb-4">
        <label for="filtro-estado" class="block mb-2 font-bold" style="color: #78350f;">Filtrar por Estado</label>
        <select id="filtro-estado" onchange="filtrarPorEstado()" class="w-full px-4 py-2 rounded-lg input-cafe">
            <option value="">Todos los estados</option>
            <option value="pendiente">Pendiente</option>
            <option value="en_preparacion">En Preparación</option>
            <option value="listo">Listo</option>
            <option value="entregado">Entregado</option>
            <option value="cancelado">Cancelado</option>
        </select>
    </div>

    <div class="card-crema rounded-lg p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-3" style="color: #78350f;">ID</th>
                        <th class="text-left p-3" style="color: #78350f;">Cliente</th>
                        <th class="text-left p-3" style="color: #78350f;">Teléfono</th>
                        <th class="text-left p-3" style="color: #78350f;">F. Pedido</th>
                        <th class="text-left p-3" style="color: #78350f;">F. Entrega</th>
                        <th class="text-left p-3" style="color: #78350f;">Total</th>
                        <th class="text-left p-3" style="color: #78350f;">Estado</th>
                        <th class="text-center p-3" style="color: #78350f;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-pedidos">
                    <tr><td colspan="8" class="text-center p-4">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para nuevo pedido -->
<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <h2 id="modal-titulo" class="text-2xl font-bold mb-6" style="color: #78350f;">Nuevo Pedido</h2>
        <form id="form-pedido" onsubmit="guardarPedido(event)">
            <input type="hidden" id="pedido-id">
            
            <div class="grid grid-cols-2 gap-4">
                <div class="mb-4">
                    <label for="id_cliente" class="block mb-2 font-bold" style="color: #78350f;">Cliente *</label>
                    <select id="id_cliente" required class="w-full px-4 py-2 rounded-lg input-cafe" onchange="actualizarNombreCliente()">
                        <option value="">Seleccione...</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="nombre_cliente" class="block mb-2 font-bold" style="color: #78350f;">Nombre Cliente *</label>
                    <input type="text" id="nombre_cliente" required class="w-full px-4 py-2 rounded-lg input-cafe">
                </div>

                <div class="mb-4">
                    <label for="telefono" class="block mb-2 font-bold" style="color: #78350f;">Teléfono</label>
                    <input type="tel" id="telefono" class="w-full px-4 py-2 rounded-lg input-cafe">
                </div>

                <div class="mb-4">
                    <label for="fecha_pedido" class="block mb-2 font-bold" style="color: #78350f;">Fecha Pedido *</label>
                    <input type="date" id="fecha_pedido" required class="w-full px-4 py-2 rounded-lg input-cafe">
                </div>

                <div class="mb-4">
                    <label for="fecha_entrega" class="block mb-2 font-bold" style="color: #78350f;">Fecha Entrega *</label>
                    <input type="date" id="fecha_entrega" required class="w-full px-4 py-2 rounded-lg input-cafe">
                </div>
            </div>

            <div class="mb-4">
                <label for="notas" class="block mb-2 font-bold" style="color: #78350f;">Notas</label>
                <textarea id="notas" rows="2" class="w-full px-4 py-2 rounded-lg input-cafe"></textarea>
            </div>

            <div class="mb-4">
                <div class="flex justify-between items-center mb-2">
                    <label class="font-bold" style="color: #78350f;">Productos del Pedido *</label>
                    <button type="button" onclick="agregarProducto()" class="px-4 py-2 rounded-lg text-white font-bold btn-editar">
                        + Agregar Producto
                    </button>
                </div>
                <div id="productos-pedido" class="space-y-2">
                    <!-- Los productos se agregarán aquí -->
                </div>
            </div>

            <div class="mb-4 text-right">
                <span class="text-2xl font-bold" style="color: #78350f;">Total: $<span id="total-pedido">0.00</span></span>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3 rounded-lg text-white font-bold btn-principal">
                    Guardar Pedido
                </button>
                <button type="button" onclick="cerrarModal()" class="flex-1 py-3 rounded-lg text-white font-bold btn-eliminar">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para ver detalle -->
<div id="modal-detalle" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-2xl w-full mx-4">
        <h2 class="text-2xl font-bold mb-6" style="color: #78350f;">Detalle del Pedido</h2>
        <div id="detalle-contenido" class="mb-6">
            <!-- Los detalles se cargarán aquí -->
        </div>
        <button onclick="cerrarModalDetalle()" class="w-full py-3 rounded-lg text-white font-bold btn-principal">
            Cerrar
        </button>
    </div>
</div>

<script>
let pedidos = [];
let pedidosFiltrados = [];
let clientes = [];
let productos = [];
let productosSeleccionados = [];

async function cargarDatos() {
    try {
        const [clientesRes, productosRes, pedidosRes] = await Promise.all([
            fetch('/api/clientes'),
            fetch('/api/productos'),
            fetch('/api/pedidos')
        ]);
        
        clientes = await clientesRes.json();
        productos = await productosRes.json();
        pedidos = await pedidosRes.json();
        pedidosFiltrados = pedidos;
        
        mostrarPedidos();
    } catch (error) {
        console.error('Error:', error);
    }
}

function filtrarPorEstado() {
    const estado = document.getElementById('filtro-estado').value;
    if (estado === '') {
        pedidosFiltrados = pedidos;
    } else {
        pedidosFiltrados = pedidos.filter(p => p.estado === estado);
    }
    mostrarPedidos();
}

function mostrarPedidos() {
    const tbody = document.getElementById('tabla-pedidos');
    if (pedidosFiltrados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center p-4">No se encontraron pedidos</td></tr>';
        return;
    }

    tbody.innerHTML = pedidosFiltrados.map(pedido => {
        const estadoColor = {
            'pendiente': 'bg-yellow-200 text-yellow-800',
            'en_preparacion': 'bg-blue-200 text-blue-800',
            'listo': 'bg-green-200 text-green-800',
            'entregado': 'bg-gray-200 text-gray-800',
            'cancelado': 'bg-red-200 text-red-800'
        };
        
        return `
        <tr class="border-b hover:bg-yellow-50">
            <td class="p-3">${pedido.id_pedido}</td>
            <td class="p-3">${pedido.nombre_cliente}</td>
            <td class="p-3">${pedido.telefono || 'N/A'}</td>
            <td class="p-3">${pedido.fecha_pedido}</td>
            <td class="p-3">${pedido.fecha_entrega}</td>
            <td class="p-3">$${parseFloat(pedido.total_pedido).toFixed(2)}</td>
            <td class="p-3">
                <span class="px-2 py-1 rounded text-xs ${estadoColor[pedido.estado] || 'bg-gray-200'}">
                    ${pedido.estado.replace('_', ' ').toUpperCase()}
                </span>
            </td>
            <td class="p-3 text-center">
                <button onclick="verDetalle(${pedido.id_pedido})" class="px-2 py-1 rounded text-white btn-editar mr-1">
                    Ver
                </button>
                ${pedido.estado !== 'entregado' && pedido.estado !== 'cancelado' ? `
                    <button onclick="cambiarEstado(${pedido.id_pedido})" class="px-2 py-1 rounded text-white btn-principal mr-1">
                        Cambiar Estado
                    </button>
                ` : ''}
                ${pedido.estado === 'listo' ? `
                    <button onclick="completarPedido(${pedido.id_pedido})" class="px-2 py-1 rounded text-white" style="background: linear-gradient(135deg, #059669, #047857);">
                        Completar
                    </button>
                ` : ''}
                ${pedido.estado === 'pendiente' ? `
                    <button onclick="eliminarPedido(${pedido.id_pedido})" class="px-2 py-1 rounded text-white btn-eliminar">
                        Eliminar
                    </button>
                ` : ''}
            </td>
        </tr>
    `}).join('');
}

function abrirModal() {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('form-pedido').reset();
    document.getElementById('pedido-id').value = '';
    productosSeleccionados = [];
    document.getElementById('productos-pedido').innerHTML = '';
    
    // Llenar select de clientes
    const selectCliente = document.getElementById('id_cliente');
    selectCliente.innerHTML = '<option value="">Seleccione...</option>' + 
        clientes.map(c => `<option value="${c.id_cliente}">${c.nombre}</option>`).join('');
    
    // Fecha por defecto
    document.getElementById('fecha_pedido').value = new Date().toISOString().split('T')[0];
    
    agregarProducto();
}

function cerrarModal() {
    document.getElementById('modal').classList.add('hidden');
}

function actualizarNombreCliente() {
    const selectCliente = document.getElementById('id_cliente');
    const clienteId = selectCliente.value;
    if (clienteId) {
        const cliente = clientes.find(c => c.id_cliente == clienteId);
        if (cliente) {
            document.getElementById('nombre_cliente').value = cliente.nombre;
        }
    }
}

function agregarProducto() {
    const container = document.getElementById('productos-pedido');
    const index = productosSeleccionados.length;
    
    const div = document.createElement('div');
    div.className = 'flex gap-2 items-end';
    div.innerHTML = `
        <div class="flex-1">
            <select class="w-full px-4 py-2 rounded-lg input-cafe producto-select" data-index="${index}" onchange="actualizarPrecio(${index})">
                <option value="">Seleccione producto...</option>
                ${productos.map(p => `<option value="${p.id_pan}" data-precio="${p.precio}" data-stock="${p.stock_disponible}">${p.nombre_pan} - $${p.precio} (Stock: ${p.stock_disponible})</option>`).join('')}
            </select>
        </div>
        <div class="w-24">
            <input type="number" min="1" value="1" class="w-full px-4 py-2 rounded-lg input-cafe cantidad-input" data-index="${index}" onchange="validarCantidad(${index})" placeholder="Cant.">
        </div>
        <div class="w-28">
            <input type="number" step="0.01" class="w-full px-4 py-2 rounded-lg input-cafe precio-input" data-index="${index}" onchange="calcularTotal()" placeholder="Precio" readonly>
        </div>
        <div class="w-32">
            <small class="text-xs stock-info" data-index="${index}" style="color: #78350f;"></small>
        </div>
        <button type="button" onclick="eliminarProductoLinea(this)" class="px-4 py-2 rounded-lg text-white btn-eliminar">
            Eliminar
        </button>
    `;
    
    container.appendChild(div);
    productosSeleccionados.push({ id_pan: null, cantidad: 1, precio_unitario: 0 });
}

function actualizarPrecio(index) {
    const select = document.querySelector(`.producto-select[data-index="${index}"]`);
    const precioInput = document.querySelector(`.precio-input[data-index="${index}"]`);
    const cantidadInput = document.querySelector(`.cantidad-input[data-index="${index}"]`);
    const stockInfo = document.querySelector(`.stock-info[data-index="${index}"]`);
    
    if (select.value) {
        const option = select.options[select.selectedIndex];
        const precio = parseFloat(option.dataset.precio);
        const stock = parseInt(option.dataset.stock);
        
        precioInput.value = precio.toFixed(2);
        cantidadInput.max = stock;
        
        productosSeleccionados[index].id_pan = select.value;
        productosSeleccionados[index].precio_unitario = precio;
        productosSeleccionados[index].stock_disponible = stock;
        
        if (stock === 0) {
            stockInfo.innerHTML = '<span class="text-red-600 font-bold">Sin stock</span>';
            cantidadInput.value = 0;
            cantidadInput.disabled = true;
        } else {
            stockInfo.innerHTML = `Disponible: ${stock}`;
            cantidadInput.disabled = false;
            validarCantidad(index);
        }
    } else {
        precioInput.value = '';
        cantidadInput.max = '';
        cantidadInput.disabled = false;
        stockInfo.innerHTML = '';
        productosSeleccionados[index].id_pan = null;
        productosSeleccionados[index].precio_unitario = 0;
        productosSeleccionados[index].stock_disponible = 0;
    }
    
    calcularTotal();
}

function validarCantidad(index) {
    const cantidadInput = document.querySelector(`.cantidad-input[data-index="${index}"]`);
    const stockInfo = document.querySelector(`.stock-info[data-index="${index}"]`);
    const select = document.querySelector(`.producto-select[data-index="${index}"]`);
    
    if (select.value) {
        const option = select.options[select.selectedIndex];
        const stock = parseInt(option.dataset.stock);
        let cantidad = parseInt(cantidadInput.value) || 0;
        
        if (cantidad > stock) {
            cantidadInput.value = stock;
            cantidad = stock;
            alert(`Stock insuficiente!\n\nSolo hay ${stock} unidades disponibles de este producto.`);
        }
        
        if (cantidad === 0) {
            stockInfo.innerHTML = `<span class="text-red-600">Disponible: ${stock}</span>`;
        } else {
            const restante = stock - cantidad;
            if (restante === 0) {
                stockInfo.innerHTML = `<span class="text-orange-600 font-bold">Quedarán: 0 (todo el stock)</span>`;
            } else if (restante < 5) {
                stockInfo.innerHTML = `<span class="text-orange-600">Quedarán: ${restante}</span>`;
            } else {
                stockInfo.innerHTML = `Quedarán: ${restante}`;
            }
        }
        
        productosSeleccionados[index].cantidad = cantidad;
    }
    
    calcularTotal();
}

function eliminarProductoLinea(btn) {
    btn.parentElement.remove();
    calcularTotal();
}

function calcularTotal() {
    let total = 0;
    document.querySelectorAll('.producto-select').forEach((select, index) => {
        if (select.value) {
            const cantidad = parseInt(document.querySelector(`.cantidad-input[data-index="${index}"]`).value) || 0;
            const precio = parseFloat(document.querySelector(`.precio-input[data-index="${index}"]`).value) || 0;
            total += cantidad * precio;
        }
    });
    
    document.getElementById('total-pedido').textContent = total.toFixed(2);
}

async function guardarPedido(event) {
    event.preventDefault();
    
    const detalles = [];
    document.querySelectorAll('.producto-select').forEach((select, index) => {
        if (select.value) {
            const cantidad = parseInt(document.querySelector(`.cantidad-input[data-index="${index}"]`).value);
            const precio = parseFloat(document.querySelector(`.precio-input[data-index="${index}"]`).value);
            detalles.push({
                id_pan: select.value,
                cantidad: cantidad,
                precio_unitario: precio
            });
        }
    });
    
    if (detalles.length === 0) {
        alert('Debe agregar al menos un producto');
        return;
    }
    
    const data = {
        id_cliente: document.getElementById('id_cliente').value,
        nombre_cliente: document.getElementById('nombre_cliente').value,
        telefono: document.getElementById('telefono').value,
        fecha_pedido: document.getElementById('fecha_pedido').value,
        fecha_entrega: document.getElementById('fecha_entrega').value,
        total_pedido: parseFloat(document.getElementById('total-pedido').textContent),
        notas: document.getElementById('notas').value,
        detalles: detalles
    };

    try {
        const response = await fetch('/api/pedidos', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        });

        if (response.ok) {
            cerrarModal();
            cargarDatos();
            alert('Pedido creado exitosamente');
        } else {
            alert('Error al crear pedido');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al crear pedido');
    }
}

async function verDetalle(id) {
    try {
        const response = await fetch(`/api/pedidos/${id}`);
        const pedido = await response.json();
        
        const contenido = document.getElementById('detalle-contenido');
        contenido.innerHTML = `
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
                <p><strong>ID:</strong> ${pedido.id_pedido}</p>
                <p><strong>Cliente:</strong> ${pedido.nombre_cliente}</p>
                <p><strong>Teléfono:</strong> ${pedido.telefono || 'N/A'}</p>
                <p><strong>Fecha Pedido:</strong> ${pedido.fecha_pedido}</p>
                <p><strong>Fecha Entrega:</strong> ${pedido.fecha_entrega}</p>
                <p><strong>Estado:</strong> ${pedido.estado.replace('_', ' ').toUpperCase()}</p>
                ${pedido.notas ? `<p><strong>Notas:</strong> ${pedido.notas}</p>` : ''}
            </div>
            
            <h3 class="font-bold mb-3" style="color: #78350f;">Productos:</h3>
            <table class="w-full mb-4">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-2">Producto</th>
                        <th class="text-center p-2">Cantidad</th>
                        <th class="text-right p-2">Precio Unit.</th>
                        <th class="text-right p-2">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    ${pedido.detalles.map(detalle => `
                        <tr class="border-b">
                            <td class="p-2">${detalle.producto ? detalle.producto.nombre_pan : 'N/A'}</td>
                            <td class="p-2 text-center">${detalle.cantidad}</td>
                            <td class="p-2 text-right">$${parseFloat(detalle.precio_unitario).toFixed(2)}</td>
                            <td class="p-2 text-right">$${(detalle.cantidad * parseFloat(detalle.precio_unitario)).toFixed(2)}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
            
            <div class="text-right text-xl font-bold" style="color: #78350f;">
                Total: $${parseFloat(pedido.total_pedido).toFixed(2)}
            </div>
        `;
        
        document.getElementById('modal-detalle').classList.remove('hidden');
    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar detalle');
    }
}

function cerrarModalDetalle() {
    document.getElementById('modal-detalle').classList.add('hidden');
}

async function cambiarEstado(id) {
    const estados = ['pendiente', 'en_preparacion', 'listo', 'entregado', 'cancelado'];
    const estadoActual = pedidos.find(p => p.id_pedido === id).estado;
    const nuevoEstado = prompt(`Estado actual: ${estadoActual}\n\nNuevo estado:\n1. pendiente\n2. en_preparacion\n3. listo\n4. entregado\n5. cancelado\n\nIngrese número:`);
    
    if (nuevoEstado && nuevoEstado >= 1 && nuevoEstado <= 5) {
        const estadoSeleccionado = estados[nuevoEstado - 1];
        
        // Confirmar si se marca como entregado
        if (estadoSeleccionado === 'entregado') {
            if (!confirm('Al marcar como ENTREGADO se creará automáticamente una venta y se descontará el stock. ¿Continuar?')) {
                return;
            }
        }
        
        try {
            const response = await fetch(`/api/pedidos/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ estado: estadoSeleccionado })
            });

            if (response.ok) {
                const data = await response.json();
                cargarDatos();
                
                if (estadoSeleccionado === 'entregado' && data.venta) {
                    alert('Pedido entregado exitosamente!\n\nVenta registrada con ID: ' + data.venta.id_venta + '\nTotal: $' + data.venta.total_venta);
                } else {
                    alert('Estado actualizado');
                }
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Error al actualizar estado');
        }
    }
}

async function completarPedido(id) {
    if (!confirm('¿Completar este pedido? Se creará una venta y se descontará el stock automáticamente.')) return;

    try {
        const response = await fetch(`/api/pedidos/${id}/completar`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            const data = await response.json();
            alert('Pedido completado y venta registrada exitosamente');
            cargarDatos();
        } else {
            const error = await response.json();
            alert('Error: ' + (error.error || 'No se pudo completar el pedido'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al completar pedido');
    }
}

async function eliminarPedido(id) {
    if (!confirm('¿Está seguro de eliminar este pedido?')) return;

    try {
        const response = await fetch(`/api/pedidos/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarDatos();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

cargarDatos();
</script>
@endsection
