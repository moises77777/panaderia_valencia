@extends('layouts.app')

@section('titulo', 'Gestión de Cajeras - Panadería Valencia')

@section('contenido')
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
<div class="max-w-6xl mx-auto">
    <div class="mb-4">
        <a href="/admin" class="inline-flex items-center px-4 py-2 rounded-lg text-white font-bold btn-editar hover:opacity-90 transition">
            ← Volver al Panel
        </a>
    </div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-4xl font-bold" style="color: #78350f;">Gestión de Cajeras</h1>
        <button onclick="abrirModal()" class="px-6 py-3 rounded-lg text-white font-bold btn-principal">
            + Nueva Cajera
        </button>
    </div>

    <div class="card-crema rounded-lg p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-3" style="color: #78350f;">ID</th>
                        <th class="text-left p-3" style="color: #78350f;">Nombre</th>
                        <th class="text-left p-3" style="color: #78350f;">Usuario</th>
                        <th class="text-left p-3" style="color: #78350f;">Empleado</th>
                        <th class="text-center p-3" style="color: #78350f;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-usuarios">
                    <tr><td colspan="5" class="text-center p-4">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal para nuevo/editar usuario -->
<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 id="modal-titulo" class="text-2xl font-bold mb-6" style="color: #78350f;">Nueva Cajera</h2>
        <form id="form-usuario" onsubmit="guardarUsuario(event)">
            <input type="hidden" id="usuario-id">
            
            <div class="mb-4">
                <label for="name" class="block mb-2 font-bold" style="color: #78350f;">Nombre Completo *</label>
                <input type="text" id="name" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="username" class="block mb-2 font-bold" style="color: #78350f;">Usuario (Login) *</label>
                <input type="text" id="username" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="password" class="block mb-2 font-bold" style="color: #78350f;">
                    Contraseña <span id="password-label">*</span>
                </label>
                <input type="password" id="password" class="w-full px-4 py-2 rounded-lg input-cafe">
                <small class="text-gray-600">Mínimo 6 caracteres</small>
            </div>

            <div class="mb-6">
                <label for="empleado_id" class="block mb-2 font-bold" style="color: #78350f;">Vincular a Empleado (Opcional)</label>
                <select id="empleado_id" class="w-full px-4 py-2 rounded-lg input-cafe">
                    <option value="">Sin vincular</option>
                </select>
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
let usuarios = [];
let empleados = [];

async function cargarDatos() {
    try {
        const [usuariosRes, empleadosRes] = await Promise.all([
            fetch('/api/usuarios'),
            fetch('/api/empleados')
        ]);
        
        usuarios = await usuariosRes.json();
        empleados = await empleadosRes.json();
        
        mostrarUsuarios();
    } catch (error) {
        console.error('Error:', error);
    }
}

function mostrarUsuarios() {
    const tbody = document.getElementById('tabla-usuarios');
    if (usuarios.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center p-4">No hay cajeras registradas</td></tr>';
        return;
    }

    tbody.innerHTML = usuarios.map(usuario => `
        <tr class="border-b hover:bg-yellow-50">
            <td class="p-3">${usuario.id}</td>
            <td class="p-3">${usuario.name}</td>
            <td class="p-3">${usuario.username}</td>
            <td class="p-3">${usuario.empleado ? usuario.empleado.nombre_empleado : 'Sin vincular'}</td>
            <td class="p-3 text-center">
                <button onclick="editarUsuario(${usuario.id})" class="px-3 py-1 rounded text-white btn-editar mr-2">
                    Editar
                </button>
                <button onclick="eliminarUsuario(${usuario.id})" class="px-3 py-1 rounded text-white btn-eliminar">
                    Eliminar
                </button>
            </td>
        </tr>
    `).join('');
}

function abrirModal(usuario = null) {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('form-usuario').reset();
    
    // Llenar select de empleados
    const selectEmpleado = document.getElementById('empleado_id');
    selectEmpleado.innerHTML = '<option value="">Sin vincular</option>' + 
        empleados.map(e => `<option value="${e.id_empleado}">${e.nombre_empleado}</option>`).join('');
    
    if (usuario) {
        document.getElementById('modal-titulo').textContent = 'Editar Cajera';
        document.getElementById('usuario-id').value = usuario.id;
        document.getElementById('name').value = usuario.name;
        document.getElementById('username').value = usuario.username;
        document.getElementById('empleado_id').value = usuario.empleado_id || '';
        document.getElementById('password').required = false;
        document.getElementById('password-label').textContent = '(dejar vacío para no cambiar)';
    } else {
        document.getElementById('modal-titulo').textContent = 'Nueva Cajera';
        document.getElementById('usuario-id').value = '';
        document.getElementById('password').required = true;
        document.getElementById('password-label').textContent = '*';
    }
}

function cerrarModal() {
    document.getElementById('modal').classList.add('hidden');
}

async function guardarUsuario(event) {
    event.preventDefault();
    
    const id = document.getElementById('usuario-id').value;
    const data = {
        name: document.getElementById('name').value,
        username: document.getElementById('username').value,
        empleado_id: document.getElementById('empleado_id').value || null,
    };

    const password = document.getElementById('password').value;
    if (password) {
        data.password = password;
    }

    try {
        const url = id ? `/api/usuarios/${id}` : '/api/usuarios';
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
            cargarDatos();
            alert(id ? 'Cajera actualizada exitosamente' : 'Cajera creada exitosamente');
        } else {
            const error = await response.json();
            alert('Error: ' + (error.message || 'No se pudo guardar'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar cajera');
    }
}

function editarUsuario(id) {
    const usuario = usuarios.find(u => u.id === id);
    if (usuario) {
        abrirModal(usuario);
    }
}

async function eliminarUsuario(id) {
    if (!confirm('¿Está seguro de eliminar esta cajera?')) return;

    try {
        const response = await fetch(`/api/usuarios/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarDatos();
            alert('Cajera eliminada exitosamente');
        } else {
            alert('Error al eliminar cajera');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al eliminar cajera');
    }
}

cargarDatos();
</script>
@endsection
