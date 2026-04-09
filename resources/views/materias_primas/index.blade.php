@extends('layouts.app')

@section('titulo', 'Materias Primas - Panadería Valencia')

@section('contenido')
<div class="max-w-6xl mx-auto">
    <div class="mb-4">
        <a href="/admin" class="inline-flex items-center px-4 py-2 rounded-lg text-white font-bold btn-editar hover:opacity-90 transition">
            ← Volver al Panel
        </a>
    </div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-4xl font-bold" style="color: #78350f;">Materias Primas</h1>
        <div class="flex gap-3">
            <button onclick="abrirModalUso()" class="px-6 py-3 rounded-lg text-white font-bold" style="background: linear-gradient(135deg, #7c3aed, #5b21b6);">
                Registrar Uso Hoy
            </button>
            <button onclick="restaurarStock()" class="px-6 py-3 rounded-lg text-white font-bold btn-editar">
                Restaurar Stock
            </button>
            <button onclick="abrirModal()" class="px-6 py-3 rounded-lg text-white font-bold btn-principal">
                + Nueva Materia Prima
            </button>
        </div>
    </div>

    <div class="card-crema rounded-lg p-6 mb-4">
        <div class="flex items-center gap-3">
            <label class="font-bold" style="color: #78350f;">Buscar:</label>
            <input type="text" id="buscar-materia" placeholder="Buscar por nombre..." class="flex-1 px-4 py-2 rounded-lg input-cafe" oninput="buscarMaterias()">
        </div>
    </div>

    <div class="card-crema rounded-lg p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-3" style="color: #78350f;">ID</th>
                        <th class="text-left p-3" style="color: #78350f;">Nombre</th>
                        <th class="text-left p-3" style="color: #78350f;">Unidad</th>
                        <th class="text-left p-3" style="color: #78350f;">Stock</th>
                        <th class="text-left p-3" style="color: #78350f;">Fecha Ingreso</th>
                        <th class="text-center p-3" style="color: #78350f;">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tabla-materias">
                    <tr><td colspan="6" class="text-center p-4">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 id="modal-titulo" class="text-2xl font-bold mb-6" style="color: #78350f;">Nueva Materia Prima</h2>
        <form id="form-materia" onsubmit="guardarMateria(event)">
            <input type="hidden" id="materia-id">
            
            <div class="mb-4">
                <label for="nombre_materia" class="block mb-2 font-bold" style="color: #78350f;">Nombre *</label>
                <input type="text" id="nombre_materia" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="unidad_fija" class="block mb-2 font-bold" style="color: #78350f;">Unidad *</label>
                <input type="text" id="unidad_fija" required class="w-full px-4 py-2 rounded-lg input-cafe" placeholder="kg, litros, unidades, etc.">
            </div>

            <div class="mb-4">
                <label for="stock_actual" class="block mb-2 font-bold" style="color: #78350f;">Stock Actual *</label>
                <input type="number" id="stock_actual" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="stock_inicial" class="block mb-2 font-bold" style="color: #78350f;">Stock Inicial (para restaurar) *</label>
                <input type="number" id="stock_inicial" required class="w-full px-4 py-2 rounded-lg input-cafe">
                <p class="text-sm mt-1" style="color: #92400e;">Este será el stock al que se restaurará con el botón</p>
            </div>

            <div class="mb-4">
                <label for="fecha_ingreso" class="block mb-2 font-bold" style="color: #78350f;">Fecha Ingreso *</label>
                <input type="date" id="fecha_ingreso" required class="w-full px-4 py-2 rounded-lg input-cafe">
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

<!-- Modal para registrar uso -->
<div id="modal-uso" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h2 class="text-2xl font-bold mb-6" style="color: #78350f;">Registrar Uso de Materia Prima</h2>
        <form id="form-uso" onsubmit="registrarUso(event)">
            <div class="mb-4">
                <label for="materia_uso" class="block mb-2 font-bold" style="color: #78350f;">Materia Prima *</label>
                <select id="materia_uso" required class="w-full px-4 py-2 rounded-lg input-cafe">
                    <option value="">Seleccione...</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="cantidad_usada" class="block mb-2 font-bold" style="color: #78350f;">Cantidad Usada *</label>
                <input type="number" step="0.01" id="cantidad_usada" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-3 rounded-lg text-white font-bold btn-principal">
                    Registrar
                </button>
                <button type="button" onclick="cerrarModalUso()" class="flex-1 py-3 rounded-lg text-white font-bold btn-eliminar">
                    Cancelar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let materias = [];

async function cargarMaterias() {
    try {
        const response = await fetch('/api/materias-primas');
        materias = await response.json();
        mostrarMaterias();
    } catch (error) {
        console.error('Error:', error);
    }
}

function buscarMaterias() {
    const busqueda = document.getElementById('buscar-materia').value.toLowerCase();
    const materiasFiltradas = materias.filter(materia => 
        materia.nombre_materia.toLowerCase().includes(busqueda)
    );
    mostrarMaterias(materiasFiltradas);
}

function mostrarMaterias(materiasMostrar = materias) {
    const tbody = document.getElementById('tabla-materias');
    if (materiasMostrar.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="text-center p-4">No hay materias primas registradas</td></tr>';
        return;
    }

    tbody.innerHTML = materiasMostrar.map(materia => {
        const stockBajo = materia.stock_actual < 5;
        return `
        <tr class="border-b hover:bg-yellow-50 ${stockBajo ? 'bg-red-50' : ''}">
            <td class="p-3">${materia.id_materia_prima}</td>
            <td class="p-3">
                ${materia.nombre_materia}
                ${stockBajo ? '<span class="ml-2 px-2 py-1 bg-red-500 text-white text-xs rounded">STOCK BAJO</span>' : ''}
            </td>
            <td class="p-3">${materia.unidad_fija}</td>
            <td class="p-3 ${stockBajo ? 'text-red-600 font-bold' : ''}">${materia.stock_actual}</td>
            <td class="p-3">${materia.fecha_ingreso}</td>
            <td class="p-3 text-center">
                <button onclick="editarMateria(${materia.id_materia_prima})" class="px-3 py-1 rounded text-white btn-editar mr-2">
                    Editar
                </button>
                <button onclick="eliminarMateria(${materia.id_materia_prima})" class="px-3 py-1 rounded text-white btn-eliminar">
                    Eliminar
                </button>
            </td>
        </tr>
    `}).join('');
}

function abrirModal(materia = null) {
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('form-materia').reset();
    
    if (materia) {
        document.getElementById('modal-titulo').textContent = 'Editar Materia Prima';
        document.getElementById('materia-id').value = materia.id_materia_prima;
        document.getElementById('nombre_materia').value = materia.nombre_materia;
        document.getElementById('unidad_fija').value = materia.unidad_fija;
        document.getElementById('stock_actual').value = materia.stock_actual;
        document.getElementById('fecha_ingreso').value = materia.fecha_ingreso;
    } else {
        document.getElementById('modal-titulo').textContent = 'Nueva Materia Prima';
        document.getElementById('materia-id').value = '';
    }
}

function cerrarModal() {
    document.getElementById('modal').classList.add('hidden');
}

function editarMateria(id) {
    const materia = materias.find(m => m.id_materia_prima === id);
    if (materia) abrirModal(materia);
}

async function guardarMateria(event) {
    event.preventDefault();
    
    const id = document.getElementById('materia-id').value;
    const data = {
        nombre_materia: document.getElementById('nombre_materia').value,
        unidad_fija: document.getElementById('unidad_fija').value,
        stock_actual: document.getElementById('stock_actual').value,
        stock_inicial: document.getElementById('stock_inicial').value,
        fecha_ingreso: document.getElementById('fecha_ingreso').value
    };

    try {
        const url = id ? `/api/materias-primas/${id}` : '/api/materias-primas';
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
            cargarMaterias();
        } else {
            alert('Error al guardar materia prima');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar materia prima');
    }
}

async function eliminarMateria(id) {
    if (!confirm('¿Estás seguro de eliminar esta materia prima?')) return;

    try {
        const response = await fetch(`/api/materias-primas/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarMaterias();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function abrirModalUso() {
    document.getElementById('modal-uso').classList.remove('hidden');
    document.getElementById('form-uso').reset();
    const select = document.getElementById('materia_uso');
    select.innerHTML = '<option value="">Seleccione...</option>' + 
        materias.map(m => `<option value="${m.id_materia_prima}">${m.nombre_materia} (${m.stock_actual} ${m.unidad_fija})</option>`).join('');
}

function cerrarModalUso() {
    document.getElementById('modal-uso').classList.add('hidden');
}

async function registrarUso(event) {
    event.preventDefault();
    
    const data = {
        id_materia_prima: document.getElementById('materia_uso').value,
        cantidad_usada: document.getElementById('cantidad_usada').value
    };

    try {
        const response = await fetch('/api/materias-primas/registrar-uso', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        });

        if (response.ok) {
            cerrarModalUso();
            cargarMaterias();
            alert('Uso registrado exitosamente');
        } else {
            alert('Error al registrar uso');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al registrar uso');
    }
}

async function restaurarStock() {
    if (!confirm('¿Estás seguro de restaurar el stock de todas las materias primas a su valor inicial?')) return;

    try {
        const response = await fetch('/api/materias-primas/restore-stock', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            alert('Stock restaurado exitosamente');
            cargarMaterias();
        } else {
            alert('Error al restaurar stock');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al restaurar stock');
    }
}

cargarMaterias();
</script>
@endsection
