@extends('layouts.app')

@section('titulo', 'Clientes - Panadería Valencia')

@section('contenido')
<div class="max-w-6xl mx-auto">
    <div class="mb-3 md:mb-4">
        <a href="/admin" class="inline-flex items-center px-3 py-2 md:px-4 md:py-2 rounded-lg text-white font-bold btn-editar hover:opacity-90 transition text-sm md:text-base">
            ← Volver al Panel
        </a>
    </div>
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4 md:mb-6 gap-3">
        <h1 class="text-2xl md:text-4xl font-bold" style="color: #78350f;">Clientes</h1>
        <button onclick="abrirModal()" class="px-4 py-2 md:px-6 md:py-3 rounded-lg text-white font-bold btn-principal text-sm md:text-base">
            + Nuevo Cliente
        </button>
    </div>

    <div class="card-crema rounded-lg p-3 md:p-6 mb-3 md:mb-4">
        <input type="text" id="buscador-clientes" onkeyup="buscarClientes()" placeholder="Buscar cliente..." class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base">
    </div>

    <div class="card-crema rounded-lg p-3 md:p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm md:text-base">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">ID</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Nombre</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Fecha Registro</th>
                        <th class="text-center p-3" style="color: #78350f;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-clientes">
                    <tr><td colspan="4" class="text-center p-4">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 id="modal-titulo" class="text-2xl font-bold mb-6" style="color: #78350f;">Nuevo Cliente</h2>
        <form id="form-cliente" onsubmit="guardarCliente(event)">
            <input type="hidden" id="cliente-id">
            
            <div class="mb-4">
                <label for="nombre" class="block mb-2 font-bold" style="color: #78350f;">Nombre *</label>
                <input type="text" id="nombre" required class="w-full px-4 py-2 rounded-lg input-cafe">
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

<script>
let clientes = [];
let clientesFiltrados = [];

async function cargarClientes() {
    try {
        const response = await fetch('/api/clientes');
        clientes = await response.json();
        clientesFiltrados = clientes;
        mostrarClientes();
    } catch (error) {
        console.error('Error:', error);
        alert('Error al cargar clientes');
    }
}

function buscarClientes() {
    const termino = document.getElementById('buscador-clientes').value.toLowerCase();
    clientesFiltrados = clientes.filter(cliente => 
        cliente.nombre.toLowerCase().includes(termino) ||
        cliente.email.toLowerCase().includes(termino) ||
        (cliente.telefono && cliente.telefono.toLowerCase().includes(termino))
    );
    mostrarClientes();
}

function mostrarClientes() {
    const tbody = document.getElementById('tabla-clientes');
    if (clientesFiltrados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" class="text-center p-4">No hay clientes registrados</td></tr>';
        return;
    }

    tbody.innerHTML = clientesFiltrados.map(cliente => `
        <tr class="border-b hover:bg-yellow-50">
            <td class="p-3">${cliente.id_cliente}</td>
            <td class="p-3">${cliente.nombre}</td>
            <td class="p-3">${new Date(cliente.created_at).toLocaleDateString()}</td>
            <td class="p-3 text-center">
                <button onclick="editarCliente(${cliente.id_cliente})" class="px-3 py-1 rounded text-white btn-editar mr-2">
                    Editar
                </button>
                <button onclick="eliminarCliente(${cliente.id_cliente})" class="px-3 py-1 rounded text-white btn-eliminar">
                    Eliminar
                </button>
            </td>
        </tr>
    `).join('');
}

function abrirModal(cliente = null) {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('form-cliente').reset();
    
    if (cliente) {
        document.getElementById('modal-titulo').textContent = 'Editar Cliente';
        document.getElementById('cliente-id').value = cliente.id_cliente;
        document.getElementById('nombre').value = cliente.nombre;
    } else {
        document.getElementById('modal-titulo').textContent = 'Nuevo Cliente';
        document.getElementById('cliente-id').value = '';
    }
}

function cerrarModal() {
    document.getElementById('modal').classList.add('hidden');
}

function editarCliente(id) {
    const cliente = clientes.find(c => c.id_cliente === id);
    if (cliente) abrirModal(cliente);
}

async function guardarCliente(event) {
    event.preventDefault();
    
    const id = document.getElementById('cliente-id').value;
    const data = {
        nombre: document.getElementById('nombre').value
    };

    try {
        const url = id ? `/api/clientes/${id}` : '/api/clientes';
        const method = id ? 'PUT' : 'POST';
        
        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        });

        if (response.ok) {
            cerrarModal();
            cargarClientes();
            alert(id ? 'Cliente actualizado' : 'Cliente creado');
        } else {
            alert('Error al guardar cliente');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar cliente');
    }
}

async function eliminarCliente(id) {
    if (!confirm('¿Estás seguro de eliminar este cliente?')) return;

    try {
        const response = await fetch(`/api/clientes/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarClientes();
            alert('Cliente eliminado');
        } else {
            alert('Error al eliminar cliente');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al eliminar cliente');
    }
}

cargarClientes();
</script>
@endsection
