@extends('layouts.app')

@section('titulo', 'Ventas - Panadería Valencia')

@section('contenido')
<div class="max-w-6xl mx-auto">
    <div class="mb-3 md:mb-4">
        <a href="/admin" class="inline-flex items-center px-3 py-2 md:px-4 md:py-2 rounded-lg text-white font-bold btn-editar hover:opacity-90 transition text-sm md:text-base">
            ← Volver al Panel
        </a>
    </div>
    <h1 class="text-2xl md:text-4xl font-bold mb-4 md:mb-6" style="color: #78350f;">Ventas</h1>

    <div class="card-crema rounded-lg p-3 md:p-6 mb-4 md:mb-6">
        <div class="mb-3 md:mb-4">
            <input type="text" id="buscador-ventas" onkeyup="buscarVentas()" placeholder="Buscar venta..." class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base">
        </div>
        <div class="flex flex-col md:flex-row gap-2 md:gap-4 md:items-end">
            <div class="flex-1">
                <label for="filtro-fecha" class="block mb-2 font-bold text-sm md:text-base" style="color: #78350f;">Filtrar por Fecha</label>
                <input type="date" id="filtro-fecha" class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base">
            </div>
            <button onclick="filtrarVentas()" class="px-4 py-2 md:px-6 md:py-2 rounded-lg text-white font-bold btn-principal text-sm md:text-base">
                Filtrar
            </button>
            <button onclick="limpiarFiltro()" class="px-4 py-2 md:px-6 md:py-2 rounded-lg text-white font-bold btn-editar text-sm md:text-base">
                Ver Todas
            </button>
        </div>
        <div class="mt-4 text-right">
            <span class="text-2xl font-bold" style="color: #78350f;">Total: <span id="total-ventas">$0.00</span></span>
        </div>
    </div>

    <div class="card-crema rounded-lg p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-3" style="color: #78350f;">ID</th>
                        <th class="text-left p-3" style="color: #78350f;">Fecha</th>
                        <th class="text-left p-3" style="color: #78350f;">Cliente</th>
                        <th class="text-left p-3" style="color: #78350f;">Empleado</th>
                        <th class="text-left p-3" style="color: #78350f;">Total</th>
                        <th class="text-center p-3" style="color: #78350f;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-ventas">
                    <tr><td colspan="6" class="text-center p-4">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para ver detalles -->
<div id="modal-detalle" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-2xl w-full mx-4">
        <h2 class="text-2xl font-bold mb-6" style="color: #78350f;">Detalle de Venta</h2>
        <div id="detalle-contenido" class="mb-6">
            <!-- Los detalles se cargarán aquí -->
        </div>
        <button onclick="cerrarModal()" class="w-full py-3 rounded-lg text-white font-bold btn-principal">
            Cerrar
        </button>
    </div>
</div>

<script>
let ventas = [];
let ventasFiltradas = [];
let totalVentas = 0;

async function cargarVentas(fecha = null) {
    try {
        let url = '/api/ventas';
        if (fecha) {
            url += `?fecha=${fecha}`;
        }
        const response = await fetch(url);
        const data = await response.json();
        ventas = data.ventas;
        ventasFiltradas = ventas;
        totalVentas = data.total;
        mostrarVentas();
        document.getElementById('total-ventas').textContent = `$${parseFloat(totalVentas).toFixed(2)}`;
    } catch (error) {
        console.error('Error:', error);
    }
}

function filtrarVentas() {
    const fecha = document.getElementById('filtro-fecha').value;
    if (fecha) {
        cargarVentas(fecha);
    } else {
        alert('Por favor selecciona una fecha');
    }
}

function limpiarFiltro() {
    document.getElementById('filtro-fecha').value = '';
    document.getElementById('buscador-ventas').value = '';
    cargarVentas();
}

function buscarVentas() {
    const texto = document.getElementById('buscador-ventas').value.toLowerCase();
    ventasFiltradas = ventas.filter(v => {
        const cliente = v.cliente ? v.cliente.nombre.toLowerCase() : '';
        const empleado = v.empleado ? v.empleado.nombre_empleado.toLowerCase() : 'terminal';
        const id = v.id_venta.toString();
        const fecha = v.fecha_venta || '';
        return cliente.includes(texto) || empleado.includes(texto) || id.includes(texto) || fecha.includes(texto);
    });
    mostrarVentas();
}

function mostrarVentas() {
    const tbody = document.getElementById('tabla-ventas');
    if (ventasFiltradas.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center p-4">No se encontraron ventas</td></tr>';
        return;
    }

    tbody.innerHTML = ventasFiltradas.map(venta => `
        <tr class="border-b hover:bg-yellow-50">
            <td class="p-3">${venta.id_venta}</td>
            <td class="p-3">${venta.fecha_venta}</td>
            <td class="p-3">${venta.cliente ? venta.cliente.nombre : 'N/A'}</td>
            <td class="p-3">${venta.empleado ? venta.empleado.nombre_empleado : 'Terminal'}</td>
            <td class="p-3">$${parseFloat(venta.total_venta).toFixed(2)}</td>
            <td class="p-3 text-center">
                <button onclick="verDetalle(${venta.id_venta})" class="px-3 py-1 rounded text-white btn-editar mr-2">
                    Ver
                </button>
                <button onclick="eliminarVenta(${venta.id_venta})" class="px-3 py-1 rounded text-white btn-eliminar">
                    Eliminar
                </button>
            </td>
        </tr>
    `).join('');
}

async function verDetalle(id) {
    try {
        const response = await fetch(`/api/ventas/${id}`);
        const venta = await response.json();
        
        const contenido = document.getElementById('detalle-contenido');
        contenido.innerHTML = `
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
                <p><strong>ID Venta:</strong> ${venta.id_venta}</p>
                <p><strong>Fecha:</strong> ${venta.fecha_venta}</p>
                <p><strong>Cliente:</strong> ${venta.cliente ? venta.cliente.nombre : 'N/A'}</p>
                <p><strong>Empleado:</strong> ${venta.empleado ? venta.empleado.nombre_empleado : 'Terminal (Sin empleado)'}</p>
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
                    ${venta.detalles.map(detalle => `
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
                Total: $${parseFloat(venta.total_venta).toFixed(2)}
            </div>
        `;
        
        document.getElementById('modal-detalle').classList.remove('hidden');
    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar detalle de venta');
    }
}

function cerrarModal() {
    document.getElementById('modal-detalle').classList.add('hidden');
}

async function eliminarVenta(id) {
    if (!confirm('¿Estás seguro de eliminar esta venta?')) return;

    try {
        const response = await fetch(`/api/ventas/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarVentas();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

cargarVentas();
</script>
@endsection
