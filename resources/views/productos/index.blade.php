@extends('layouts.app')

@section('titulo', 'Productos - Panadería Valencia')

@section('contenido')
<div class="max-w-6xl mx-auto">
    <div class="mb-3 md:mb-4">
        <a href="/admin" class="inline-flex items-center px-3 py-2 md:px-4 md:py-2 rounded-lg text-white font-bold btn-editar hover:opacity-90 transition text-sm md:text-base">
            ← Volver al Panel
        </a>
    </div>
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4 md:mb-6 gap-3">
        <h1 class="text-2xl md:text-4xl font-bold" style="color: #78350f;">Productos</h1>
        <div class="flex flex-col sm:flex-row gap-2 md:gap-3">
            <button onclick="restaurarStock()" class="px-4 py-2 md:px-6 md:py-3 rounded-lg text-white font-bold btn-editar text-sm md:text-base">
                Restaurar Stock
            </button>
            <button onclick="abrirModal()" class="px-4 py-2 md:px-6 md:py-3 rounded-lg text-white font-bold btn-principal text-sm md:text-base">
                + Nuevo Producto
            </button>
        </div>
    </div>

    <div class="card-crema rounded-lg p-3 md:p-6 mb-3 md:mb-4">
        <input type="text" id="buscador-productos" onkeyup="buscarProductos()" placeholder="Buscar producto..." class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base">
    </div>

    <div class="card-crema rounded-lg p-3 md:p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm md:text-base">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">ID</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Nombre</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Precio</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Stock</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Imagen</th>
                        <th class="text-center p-2 md:p-3" style="color: #78350f;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-productos">
                    <tr><td colspan="6" class="text-center p-4">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 id="modal-titulo" class="text-2xl font-bold mb-6" style="color: #78350f;">Nuevo Producto</h2>
        <form id="form-producto" onsubmit="guardarProducto(event)">
            <input type="hidden" id="producto-id">
            
            <div class="mb-4">
                <label for="nombre_pan" class="block mb-2 font-bold" style="color: #78350f;">Nombre *</label>
                <input type="text" id="nombre_pan" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="precio" class="block mb-2 font-bold" style="color: #78350f;">Precio *</label>
                <input type="number" step="0.01" id="precio" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="stock_disponible" class="block mb-2 font-bold" style="color: #78350f;">Stock Actual *</label>
                <input type="number" id="stock_disponible" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="stock_inicial" class="block mb-2 font-bold" style="color: #78350f;">Stock Inicial (para restaurar) *</label>
                <input type="number" id="stock_inicial" required class="w-full px-4 py-2 rounded-lg input-cafe">
                <p class="text-sm mt-1" style="color: #92400e;">Este será el stock al que se restaurará con el botón</p>
            </div>

            <div class="mb-4">
                <label for="imagen" class="block mb-2 font-bold" style="color: #78350f;">Imagen</label>
                <input type="file" id="imagen" accept="image/*" class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3 rounded-lg text-white font-bold btn-principal">
                    Guardar
                </button>
                <button type="button" onclick="cerrarModal()" class="flex-1 py-3 rounded-lg text-white font-bold btn-eliminar">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .btn-principal {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: #fff;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
        transition: background 0.3s ease;
    }
    .btn-principal:hover {
        background: linear-gradient(135deg, #764ba2, #667eea);
    }
    .input-cafe {
        border: 1px solid #e2e8f0;
        padding: 0.5rem 1rem;
        border-radius: 0.375rem;
    }
    .card-crema {
        background-color: #fff;
        border-radius: 0.5rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 1rem;
    }
</style>

<script>
let productos = [];
let productosFiltrados = [];

async function cargarProductos() {
    try {
        const response = await fetch('/api/productos');
        productos = await response.json();
        productosFiltrados = productos;
        mostrarProductos();
    } catch (error) {
        console.error('Error:', error);
    }
}

function buscarProductos() {
    const termino = document.getElementById('buscador-productos').value.toLowerCase();
    productosFiltrados = productos.filter(producto => 
        producto.nombre_pan.toLowerCase().includes(termino)
    );
    mostrarProductos();
}

function mostrarProductos() {
    const tbody = document.getElementById('tabla-productos');
    if (productosFiltrados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center p-4">No se encontraron productos</td></tr>';
        return;
    }

    tbody.innerHTML = productosFiltrados.map(producto => {
        const stockBajo = producto.stock_disponible < 5;
        return `
        <tr class="border-b hover:bg-yellow-50 ${stockBajo ? 'bg-red-50' : ''}">
            <td class="p-3">${producto.id_pan}</td>
            <td class="p-3">
                ${producto.nombre_pan}
                ${stockBajo ? '<span class="ml-2 px-2 py-1 bg-red-500 text-white text-xs rounded">STOCK BAJO</span>' : ''}
            </td>
            <td class="p-3">$${parseFloat(producto.precio).toFixed(2)}</td>
            <td class="p-3 ${stockBajo ? 'text-red-600 font-bold' : ''}">${producto.stock_disponible}</td>
            <td class="p-3">${producto.imagen ? 'Sí' : 'No'}</td>
            <td class="p-3 text-center">
                <button onclick="editarProducto(${producto.id_pan})" class="px-3 py-1 rounded text-white btn-editar mr-2">
                    Editar
                </button>
                <button onclick="eliminarProducto(${producto.id_pan})" class="px-3 py-1 rounded text-white btn-eliminar">
                    Eliminar
                </button>
            </td>
        </tr>
    `}).join('');
}

function abrirModal(producto = null) {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('form-producto').reset();
    
    if (producto) {
        document.getElementById('modal-titulo').textContent = 'Editar Producto';
        document.getElementById('producto-id').value = producto.id_pan;
        document.getElementById('nombre_pan').value = producto.nombre_pan;
        document.getElementById('precio').value = producto.precio;
        document.getElementById('stock_disponible').value = producto.stock_disponible;
        document.getElementById('stock_inicial').value = producto.stock_inicial || producto.stock_disponible;
    } else {
        document.getElementById('modal-titulo').textContent = 'Nuevo Producto';
        document.getElementById('producto-id').value = '';
    }
}

function cerrarModal() {
    document.getElementById('modal').classList.add('hidden');
}

function editarProducto(id) {
    const producto = productos.find(p => p.id_pan === id);
    if (producto) abrirModal(producto);
}

async function guardarProducto(event) {
    event.preventDefault();
    
    const id = document.getElementById('producto-id').value;
    const formData = new FormData();
    
    formData.append('nombre_pan', document.getElementById('nombre_pan').value);
    formData.append('precio', document.getElementById('precio').value);
    formData.append('stock_disponible', document.getElementById('stock_disponible').value);
    formData.append('stock_inicial', document.getElementById('stock_inicial').value);
    
    const imagenFile = document.getElementById('imagen').files[0];
    if (imagenFile) {
        formData.append('imagen', imagenFile);
    }

    try {
        const url = id ? `/api/productos/${id}` : '/api/productos';
        const method = id ? 'POST' : 'POST';
        
        if (id) {
            formData.append('_method', 'PUT');
        }
        
        const response = await fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: formData
        });

        if (response.ok) {
            cerrarModal();
            cargarProductos();
        } else {
            alert('Error al guardar producto');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar producto');
    }
}

async function eliminarProducto(id) {
    if (!confirm('¿Estás seguro de eliminar este producto?')) return;

    try {
        const response = await fetch(`/api/productos/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarProductos();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

async function restaurarStock() {
    if (!confirm('¿Estás seguro de restaurar el stock de todos los productos a su valor inicial?')) return;

    try {
        const response = await fetch('/api/productos/restore-stock', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            alert('Stock restaurado exitosamente');
            cargarProductos();
        } else {
            alert('Error al restaurar stock');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al restaurar stock');
    }
}

cargarProductos();
</script>
@endsection
