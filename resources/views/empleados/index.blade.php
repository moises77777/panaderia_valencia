@extends('layouts.app')

@section('titulo', 'Empleados - Panadería Valencia')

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
    <div class="mb-3 md:mb-4">
        <a href="/admin" class="inline-flex items-center px-3 py-2 md:px-4 md:py-2 rounded-lg text-white font-bold btn-editar hover:opacity-90 transition text-sm md:text-base">
            ← Volver al Panel
        </a>
    </div>
    <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-4 md:mb-6 gap-3">
        <h1 class="text-2xl md:text-4xl font-bold" style="color: #78350f;">Empleados</h1>
        <button onclick="abrirModal()" class="px-4 py-2 md:px-6 md:py-3 rounded-lg text-white font-bold btn-principal text-sm md:text-base">
            + Nuevo Empleado
        </button>
    </div>

    <div class="card-crema rounded-lg p-3 md:p-6">
        <div class="overflow-x-auto">
            <table class="w-full text-sm md:text-base">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">ID</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Nombre</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Rol</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Salario</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Fecha Contratación</th>
                        <th class="text-left p-2 md:p-3" style="color: #78350f;">Estado</th>
                        <th class="text-center p-2 md:p-3" style="color: #78350f;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-empleados">
                    <tr><td colspan="7" class="text-center p-4">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sección de Gestión de Usuarios/Cajeras -->
    <div class="mt-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold" style="color: #78350f;">Usuarios del Sistema</h2>
            <button onclick="abrirModalUsuario()" class="px-6 py-3 rounded-lg text-white font-bold btn-principal">
                + Nuevo Usuario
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
                            <th class="text-left p-3" style="color: #78350f;">Rol</th>
                            <th class="text-left p-3" style="color: #78350f;">Empleado</th>
                            <th class="text-center p-3" style="color: #78350f;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="tabla-usuarios">
                        <tr><td colspan="6" class="text-center p-4">Cargando...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 id="modal-titulo" class="text-2xl font-bold mb-6" style="color: #78350f;">Nuevo Empleado</h2>
        <form id="form-empleado" onsubmit="guardarEmpleado(event)">
            <input type="hidden" id="empleado-id">
            
            <div class="mb-4">
                <label for="nombre_empleado" class="block mb-2 font-bold" style="color: #78350f;">Nombre *</label>
                <input type="text" id="nombre_empleado" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="rol" class="block mb-2 font-bold" style="color: #78350f;">Rol *</label>
                <input type="text" id="rol" list="roles-list" required class="w-full px-4 py-2 rounded-lg input-cafe" placeholder="Selecciona o escribe un rol">
                <datalist id="roles-list">
                    <option value="cajera">
                    <option value="panadero">
                    <option value="repartidor">
                    <option value="ayudante">
                    <option value="limpieza">
                </datalist>
            </div>

            <div class="mb-4">
                <label for="salario" class="block mb-2 font-bold" style="color: #78350f;">Salario *</label>
                <input type="number" step="0.01" id="salario" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="fecha_contratacion" class="block mb-2 font-bold" style="color: #78350f;">Fecha Contratación *</label>
                <input type="date" id="fecha_contratacion" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="estado" class="block mb-2 font-bold" style="color: #78350f;">Estado *</label>
                <select id="estado" required class="w-full px-4 py-2 rounded-lg input-cafe">
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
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

<!-- Modal para nuevo/editar usuario -->
<div id="modal-usuario" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 id="modal-usuario-titulo" class="text-2xl font-bold mb-6" style="color: #78350f;">Nuevo Usuario</h2>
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

            <div class="mb-4">
                <label for="role" class="block mb-2 font-bold" style="color: #78350f;">Rol *</label>
                <select id="role" required class="w-full px-4 py-2 rounded-lg input-cafe">
                    <option value="cajera">Cajera</option>
                    <option value="jefe">Jefe</option>
                </select>
            </div>

            <div class="mb-6">
                <label for="empleado_id_usuario" class="block mb-2 font-bold" style="color: #78350f;">Vincular a Empleado (Opcional)</label>
                <select id="empleado_id_usuario" class="w-full px-4 py-2 rounded-lg input-cafe">
                    <option value="">Sin vincular</option>
                </select>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3 rounded-lg text-white font-bold btn-principal">
                    Guardar
                </button>
                <button type="button" onclick="cerrarModalUsuario()" class="flex-1 py-3 rounded-lg text-white font-bold btn-eliminar">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let empleados = [];
let usuarios = [];

async function cargarDatos() {
    try {
        const [empleadosRes, usuariosRes] = await Promise.all([
            fetch('/api/empleados'),
            fetch('/api/usuarios')
        ]);
        empleados = await empleadosRes.json();
        usuarios = await usuariosRes.json();
        mostrarEmpleados();
        mostrarUsuarios();
    } catch (error) {
        console.error('Error:', error);
    }
}

async function cargarEmpleados() {
    cargarDatos();
}

function mostrarEmpleados() {
    const tbody = document.getElementById('tabla-empleados');
    if (empleados.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center p-4">No hay empleados registrados</td></tr>';
        return;
    }

    tbody.innerHTML = empleados.map(empleado => `
        <tr class="border-b hover:bg-yellow-50">
            <td class="p-3">${empleado.id_empleado}</td>
            <td class="p-3">${empleado.nombre_empleado}</td>
            <td class="p-3">${empleado.rol}</td>
            <td class="p-3">$${parseFloat(empleado.salario).toFixed(2)}</td>
            <td class="p-3">${empleado.fecha_contratacion}</td>
            <td class="p-3">
                <span class="px-2 py-1 rounded text-white text-sm ${empleado.estado === 'activo' ? 'bg-green-600' : 'bg-red-600'}">
                    ${empleado.estado}
                </span>
            </td>
            <td class="p-3 text-center">
                <button onclick="editarEmpleado(${empleado.id_empleado})" class="px-3 py-1 rounded text-white btn-editar mr-2">
                    Editar
                </button>
                <button onclick="eliminarEmpleado(${empleado.id_empleado})" class="px-3 py-1 rounded text-white btn-eliminar">
                    Eliminar
                </button>
            </td>
        </tr>
    `).join('');
}

function abrirModal(empleado = null) {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('form-empleado').reset();
    
    if (empleado) {
        document.getElementById('modal-titulo').textContent = 'Editar Empleado';
        document.getElementById('empleado-id').value = empleado.id_empleado;
        document.getElementById('nombre_empleado').value = empleado.nombre_empleado;
        document.getElementById('rol').value = empleado.rol;
        document.getElementById('salario').value = empleado.salario;
        document.getElementById('fecha_contratacion').value = empleado.fecha_contratacion;
        document.getElementById('estado').value = empleado.estado;
    } else {
        document.getElementById('modal-titulo').textContent = 'Nuevo Empleado';
        document.getElementById('empleado-id').value = '';
    }
}

function cerrarModal() {
    document.getElementById('modal').classList.add('hidden');
}

function editarEmpleado(id) {
    const empleado = empleados.find(e => e.id_empleado === id);
    if (empleado) abrirModal(empleado);
}

async function guardarEmpleado(event) {
    event.preventDefault();
    
    const id = document.getElementById('empleado-id').value;
    const data = {
        nombre_empleado: document.getElementById('nombre_empleado').value,
        rol: document.getElementById('rol').value,
        salario: document.getElementById('salario').value,
        fecha_contratacion: document.getElementById('fecha_contratacion').value,
        estado: document.getElementById('estado').value
    };

    try {
        const url = id ? `/api/empleados/${id}` : '/api/empleados';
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
            cargarEmpleados();
        } else {
            alert('Error al guardar empleado');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar empleado');
    }
}

async function eliminarEmpleado(id) {
    if (!confirm('¿Estás seguro de eliminar este empleado?')) return;

    try {
        const response = await fetch(`/api/empleados/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarEmpleados();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function mostrarUsuarios() {
    const tbody = document.getElementById('tabla-usuarios');
    if (usuarios.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center p-4">No hay usuarios registrados</td></tr>';
        return;
    }

    tbody.innerHTML = usuarios.map(usuario => `
        <tr class="border-b hover:bg-yellow-50">
            <td class="p-3">${usuario.id}</td>
            <td class="p-3">${usuario.name}</td>
            <td class="p-3">${usuario.username}</td>
            <td class="p-3">
                <span class="px-2 py-1 rounded text-white text-sm ${usuario.role === 'jefe' ? 'bg-purple-600' : 'bg-blue-600'}">
                    ${usuario.role}
                </span>
            </td>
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

function abrirModalUsuario(usuario = null) {
    document.getElementById('modal-usuario').classList.remove('hidden');
    document.getElementById('form-usuario').reset();
    
    const selectEmpleado = document.getElementById('empleado_id_usuario');
    selectEmpleado.innerHTML = '<option value="">Sin vincular</option>' + 
        empleados.map(e => `<option value="${e.id_empleado}">${e.nombre_empleado}</option>`).join('');
    
    if (usuario) {
        document.getElementById('modal-usuario-titulo').textContent = 'Editar Usuario';
        document.getElementById('usuario-id').value = usuario.id;
        document.getElementById('name').value = usuario.name;
        document.getElementById('username').value = usuario.username;
        document.getElementById('role').value = usuario.role;
        document.getElementById('empleado_id_usuario').value = usuario.empleado_id || '';
        document.getElementById('password').required = false;
        document.getElementById('password-label').textContent = '(dejar vacío para no cambiar)';
    } else {
        document.getElementById('modal-usuario-titulo').textContent = 'Nuevo Usuario';
        document.getElementById('usuario-id').value = '';
        document.getElementById('password').required = true;
        document.getElementById('password-label').textContent = '*';
    }
}

function cerrarModalUsuario() {
    document.getElementById('modal-usuario').classList.add('hidden');
}

async function guardarUsuario(event) {
    event.preventDefault();
    
    const id = document.getElementById('usuario-id').value;
    const data = {
        name: document.getElementById('name').value,
        username: document.getElementById('username').value,
        role: document.getElementById('role').value,
        empleado_id: document.getElementById('empleado_id_usuario').value || null,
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
            cerrarModalUsuario();
            cargarDatos();
            alert(id ? 'Usuario actualizado exitosamente' : 'Usuario creado exitosamente');
        } else {
            const error = await response.json();
            alert('Error: ' + (error.message || 'No se pudo guardar'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar usuario');
    }
}

function editarUsuario(id) {
    const usuario = usuarios.find(u => u.id === id);
    if (usuario) {
        abrirModalUsuario(usuario);
    }
}

async function eliminarUsuario(id) {
    if (!confirm('¿Está seguro de eliminar este usuario?')) return;

    try {
        const response = await fetch(`/api/usuarios/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarDatos();
            alert('Usuario eliminado exitosamente');
        } else {
            alert('Error al eliminar usuario');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al eliminar usuario');
    }
}

cargarDatos();
</script>
@endsection
