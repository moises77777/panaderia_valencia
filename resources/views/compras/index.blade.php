@extends('layouts.app')

@section('titulo', 'Compras - Panadería Valencia')

@section('contenido')
<div class="max-w-6xl mx-auto">
    <div class="mb-4">
        <a href="/admin" class="inline-flex items-center px-4 py-2 rounded-lg text-white font-bold btn-editar hover:opacity-90 transition">
            ← Volver al Panel
        </a>
    </div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-4xl font-bold" style="color: #78350f;">Compras</h1>
        <button onclick="abrirModal()" class="px-6 py-3 rounded-lg text-white font-bold btn-principal">
            + Nueva Compra
        </button>
    </div>

    <div class="card-crema rounded-lg p-6 mb-4">
        <div class="flex items-center gap-3">
            <label class="font-bold" style="color: #78350f;">Buscar:</label>
            <input type="text" id="buscar-compra" placeholder="Buscar por empleado o notas..." class="flex-1 px-4 py-2 rounded-lg input-cafe" oninput="buscarCompras()">
        </div>
    </div>

    <div class="card-crema rounded-lg p-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2" style="border-color: #92400e;">
                        <th class="text-left p-3" style="color: #78350f;">ID</th>
                        <th class="text-left p-3" style="color: #78350f;">Fecha</th>
                        <th class="text-left p-3" style="color: #78350f;">Empleado</th>
                        <th class="text-left p-3" style="color: #78350f;">Total</th>
                        <th class="text-left p-3" style="color: #78350f;">Notas</th>
                        <th class="text-center p-3" style="color: #78350f;">Acciones</th>
                        <th class="text-center p-3" style="color: #78350f;">Detalle</th>
                    </tr>
                </thead>
                <tbody id="tabla-compras">
                    <tr><td colspan="7" class="text-center p-4">Cargando...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-y-auto">
    <div class="bg-white rounded-lg p-8 max-w-2xl w-full mx-4 my-8">
        <h2 id="modal-titulo" class="text-2xl font-bold mb-6" style="color: #78350f;">Nueva Compra</h2>
        <form id="form-compra" onsubmit="guardarCompra(event)">
            <div class="mb-4">
                <label for="fecha_compra" class="block mb-2 font-bold" style="color: #78350f;">Fecha *</label>
                <input type="date" id="fecha_compra" required class="w-full px-4 py-2 rounded-lg input-cafe">
            </div>

            <div class="mb-4">
                <label for="id_empleado" class="block mb-2 font-bold" style="color: #78350f;">Empleado *</label>
                <select id="id_empleado" required class="w-full px-4 py-2 rounded-lg input-cafe">
                    <option value="">Seleccione...</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-bold" style="color: #78350f;">Materias Primas *</label>
                <div id="materias-compra" class="space-y-2 mb-2"></div>
                <button type="button" onclick="agregarMateria()" class="px-4 py-2 rounded-lg text-white btn-principal">
                    + Agregar Materia Prima
                </button>
            </div>

            <div class="mb-4 p-4 bg-yellow-50 rounded-lg">
                <p class="font-bold" style="color: #78350f;">Total: $<span id="total-compra">0.00</span></p>
            </div>

            <div class="mb-4">
                <label for="notas" class="block mb-2 font-bold" style="color: #78350f;">Notas</label>
                <textarea id="notas" rows="3" class="w-full px-4 py-2 rounded-lg input-cafe"></textarea>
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

<div id="modal-detalle" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-2xl w-full mx-4">
        <h2 class="text-2xl font-bold mb-6" style="color: #78350f;">Detalle de Compra</h2>
        <div id="detalle-contenido"></div>
        <button onclick="cerrarModalDetalle()" class="mt-4 px-6 py-3 rounded-lg text-white font-bold btn-eliminar">
            Cerrar
        </button>
    </div>
</div>

<script>
let compras = [];
let empleados = [];
let materiasPrimas = [];
let materiasSeleccionadas = [];

async function cargarDatos() {
    try {
        const [empleadosRes, materiasRes] = await Promise.all([
            fetch('/api/empleados'),
            fetch('/api/materias-primas')
        ]);
        empleados = await empleadosRes.json();
        materiasPrimas = await materiasRes.json();
        
        const select = document.getElementById('id_empleado');
        select.innerHTML = '<option value="">Seleccione...</option>' + 
            empleados.filter(e => e.estado === 'activo').map(e => 
                `<option value="${e.id_empleado}">${e.nombre_empleado}</option>`
            ).join('');
    } catch (error) {
        console.error('Error:', error);
    }
}

async function cargarCompras() {
    try {
        const response = await fetch('/api/compras');
        compras = await response.json();
        mostrarCompras();
    } catch (error) {
        console.error('Error:', error);
    }
}

function buscarCompras() {
    const busqueda = document.getElementById('buscar-compra').value.toLowerCase();
    const comprasFiltradas = compras.filter(compra => {
        const empleado = compra.empleado ? compra.empleado.nombre_empleado.toLowerCase() : '';
        const notas = compra.notas ? compra.notas.toLowerCase() : '';
        return empleado.includes(busqueda) || notas.includes(busqueda);
    });
    mostrarCompras(comprasFiltradas);
}

function mostrarCompras(comprasMostrar = compras) {
    const tbody = document.getElementById('tabla-compras');
    if (comprasMostrar.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center p-4">No hay compras registradas</td></tr>';
        return;
    }

    tbody.innerHTML = comprasMostrar.map(compra => `
        <tr class="border-b hover:bg-yellow-50">
            <td class="p-3">${compra.id_compra}</td>
            <td class="p-3">${compra.fecha_compra}</td>
            <td class="p-3">${compra.empleado ? compra.empleado.nombre_empleado : 'N/A'}</td>
            <td class="p-3">$${parseFloat(compra.total_compra).toFixed(2)}</td>
            <td class="p-3">${compra.notas || '-'}</td>
            <td class="p-3 text-center">
                <button onclick="eliminarCompra(${compra.id_compra})" class="px-3 py-1 rounded text-white btn-eliminar">
                    Eliminar
                </button>
            </td>
            <td class="p-3 text-center">
                <button onclick="verDetalle(${compra.id_compra})" class="px-3 py-1 rounded text-white btn-editar">
                    Ver
                </button>
            </td>
        </tr>
    `).join('');
}

async function abrirModal() {
    // Asegurar que las materias primas estén cargadas
    if (materiasPrimas.length === 0) {
        await cargarDatos();
    }
    
    document.getElementById('modal').classList.remove('hidden');
    document.getElementById('form-compra').reset();
    document.getElementById('fecha_compra').value = new Date().toISOString().split('T')[0];
    materiasSeleccionadas = [];
    document.getElementById('materias-compra').innerHTML = '';
    document.getElementById('total-compra').textContent = '0.00';
    agregarMateria();
}

function agregarMateria() {
    const container = document.getElementById('materias-compra');
    const index = materiasSeleccionadas.length;
    
    const div = document.createElement('div');
    div.className = 'flex gap-2 items-end';
    div.innerHTML = `
        <div class="flex-1">
            <select class="w-full px-4 py-2 rounded-lg input-cafe materia-select" data-index="${index}" onchange="calcularTotal()">
                <option value="">Seleccione materia prima...</option>
                ${materiasPrimas.map(m => `<option value="${m.id_materia_prima}">${m.nombre_materia} (${m.unidad_fija})</option>`).join('')}
            </select>
        </div>
        <div class="w-28">
            <input type="number" step="0.01" min="0.01" value="1" class="w-full px-4 py-2 rounded-lg input-cafe cantidad-input" data-index="${index}" onchange="calcularTotal()" placeholder="Cant.">
        </div>
        <div class="w-32">
            <input type="number" step="0.01" min="0" class="w-full px-4 py-2 rounded-lg input-cafe precio-input" data-index="${index}" onchange="calcularTotal()" placeholder="Precio">
        </div>
        <button type="button" onclick="eliminarMateriaLinea(this)" class="px-4 py-2 rounded-lg text-white btn-eliminar">
            Eliminar
        </button>
    `;
    
    container.appendChild(div);
    materiasSeleccionadas.push({ id_materia_prima: null, cantidad: 1, precio_unitario: 0 });
}

function eliminarMateriaLinea(btn) {
    btn.parentElement.remove();
    calcularTotal();
}

function calcularTotal() {
    let total = 0;
    const selects = document.querySelectorAll('.materia-select');
    
    selects.forEach((select, index) => {
        const cantidad = parseFloat(document.querySelector(`.cantidad-input[data-index="${index}"]`).value) || 0;
        const precio = parseFloat(document.querySelector(`.precio-input[data-index="${index}"]`).value) || 0;
        total += cantidad * precio;
    });
    
    document.getElementById('total-compra').textContent = total.toFixed(2);
}

function cerrarModal() {
    document.getElementById('modal').classList.add('hidden');
}

async function verDetalle(id) {
    try {
        const response = await fetch(`/api/compras/${id}`);
        const compra = await response.json();
        
        const contenido = document.getElementById('detalle-contenido');
        contenido.innerHTML = `
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
                <p><strong>ID:</strong> ${compra.id_compra}</p>
                <p><strong>Fecha:</strong> ${compra.fecha_compra}</p>
                <p><strong>Empleado:</strong> ${compra.empleado ? compra.empleado.nombre_empleado : 'N/A'}</p>
                <p><strong>Notas:</strong> ${compra.notas || '-'}</p>
            </div>
            
            <h3 class="font-bold text-lg mb-3" style="color: #78350f;">Materias Primas Compradas:</h3>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b-2" style="border-color: #92400e;">
                            <th class="text-left p-2" style="color: #78350f;">Materia Prima</th>
                            <th class="text-left p-2" style="color: #78350f;">Cantidad</th>
                            <th class="text-left p-2" style="color: #78350f;">Precio Unit.</th>
                            <th class="text-left p-2" style="color: #78350f;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${compra.detalles && compra.detalles.length > 0 ? compra.detalles.map(d => `
                            <tr class="border-b">
                                <td class="p-2">${d.materia_prima ? d.materia_prima.nombre_materia : 'N/A'}</td>
                                <td class="p-2">${d.cantidad} ${d.materia_prima ? d.materia_prima.unidad_fija : ''}</td>
                                <td class="p-2">$${parseFloat(d.precio_unitario).toFixed(2)}</td>
                                <td class="p-2">$${parseFloat(d.subtotal).toFixed(2)}</td>
                            </tr>
                        `).join('') : '<tr><td colspan="4" class="text-center p-4">Sin detalles</td></tr>'}
                    </tbody>
                    <tfoot>
                        <tr class="font-bold" style="color: #78350f;">
                            <td colspan="3" class="p-2 text-right">TOTAL:</td>
                            <td class="p-2">$${parseFloat(compra.total_compra).toFixed(2)}</td>
                        </tr>
                    </tfoot>
                </table>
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

async function guardarCompra(event) {
    event.preventDefault();
    
    // Recopilar detalles de materias primas
    const detalles = [];
    const selects = document.querySelectorAll('.materia-select');
    
    for (let i = 0; i < selects.length; i++) {
        const idMateria = selects[i].value;
        const cantidad = parseFloat(document.querySelector(`.cantidad-input[data-index="${i}"]`).value);
        const precio = parseFloat(document.querySelector(`.precio-input[data-index="${i}"]`).value);
        
        if (idMateria && cantidad > 0 && precio >= 0) {
            detalles.push({
                id_materia_prima: parseInt(idMateria),
                cantidad: cantidad,
                precio_unitario: precio
            });
        }
    }
    
    if (detalles.length === 0) {
        alert('Debe agregar al menos una materia prima');
        return;
    }
    
    const data = {
        fecha_compra: document.getElementById('fecha_compra').value,
        id_empleado: document.getElementById('id_empleado').value,
        notas: document.getElementById('notas').value,
        detalles: detalles
    };

    try {
        const response = await fetch('/api/compras', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify(data)
        });

        if (response.ok) {
            cerrarModal();
            cargarCompras();
            alert('Compra registrada exitosamente!\n\nEl stock de materias primas se ha actualizado automáticamente.');
        } else {
            const error = await response.json();
            alert('Error: ' + (error.error || 'No se pudo guardar'));
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al guardar compra');
    }
}

async function eliminarCompra(id) {
    if (!confirm('¿Estás seguro de eliminar esta compra?')) return;

    try {
        const response = await fetch(`/api/compras/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });

        if (response.ok) {
            cargarCompras();
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

cargarDatos();
cargarCompras();
</script>
@endsection
