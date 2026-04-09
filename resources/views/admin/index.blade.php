@extends('layouts.app')

@section('titulo', 'Panel de Administración - Panadería Valencia')

@section('contenido')
<div class="max-w-6xl mx-auto">
    <h1 class="text-4xl font-bold mb-8" style="color: #78350f;">Panel de Administración</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <a href="/clientes" class="card-crema rounded-lg p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-bold text-center" style="color: #78350f;">Clientes</h2>
        </a>

        <a href="/empleados" class="card-crema rounded-lg p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-bold text-center" style="color: #78350f;">Empleados</h2>
        </a>

        <a href="/productos" class="card-crema rounded-lg p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-bold text-center" style="color: #78350f;">Productos</h2>
        </a>

        <a href="/materias-primas" class="card-crema rounded-lg p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-bold text-center" style="color: #78350f;">Materias Primas</h2>
        </a>

        <a href="/compras" class="card-crema rounded-lg p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-bold text-center" style="color: #78350f;">Compras</h2>
        </a>

        <a href="/ventas" class="card-crema rounded-lg p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-bold text-center" style="color: #78350f;">Ventas</h2>
        </a>

        <a href="/admin/pedidos" class="card-crema rounded-lg p-6 hover:shadow-xl transition">
            <h2 class="text-xl font-bold text-center" style="color: #78350f;">Pedidos</h2>
        </a>
    </div>

    <div class="card-crema rounded-lg p-8">
        <h2 class="text-2xl font-bold mb-6" style="color: #78350f;">Resumen General</h2>
        <div id="estadisticas" class="grid grid-cols-2 md:grid-cols-3 gap-4">
            <!-- Las estadísticas se cargarán aquí -->
        </div>
    </div>
</div>

<script>
async function cargarEstadisticas() {
    try {
        const response = await fetch('/api/estadisticas');
        const stats = await response.json();
        const container = document.getElementById('estadisticas');
        container.innerHTML = `
            <div class="bg-white rounded-lg p-4 border-2" style="border-color: #92400e;">
                <div class="text-2xl font-bold" style="color: #78350f;">${stats.total_clientes}</div>
                <div class="text-sm" style="color: #92400e;">Clientes</div>
            </div>
            <div class="bg-white rounded-lg p-4 border-2" style="border-color: #92400e;">
                <div class="text-2xl font-bold" style="color: #78350f;">${stats.total_empleados}</div>
                <div class="text-sm" style="color: #92400e;">Empleados</div>
            </div>
            <div class="bg-white rounded-lg p-4 border-2" style="border-color: #92400e;">
                <div class="text-2xl font-bold" style="color: #78350f;">${stats.total_productos}</div>
                <div class="text-sm" style="color: #92400e;">Productos</div>
            </div>
            <div class="bg-white rounded-lg p-4 border-2" style="border-color: #92400e;">
                <div class="text-2xl font-bold" style="color: #78350f;">${stats.total_materias_primas}</div>
                <div class="text-sm" style="color: #92400e;">Materias Primas</div>
            </div>
            <div class="bg-white rounded-lg p-4 border-2" style="border-color: #92400e;">
                <div class="text-2xl font-bold" style="color: #78350f;">${stats.total_ventas}</div>
                <div class="text-sm" style="color: #92400e;">Ventas</div>
            </div>
            <div class="bg-white rounded-lg p-4 border-2" style="border-color: #92400e;">
                <div class="text-2xl font-bold" style="color: #78350f;">${stats.total_compras}</div>
                <div class="text-sm" style="color: #92400e;">Compras</div>
            </div>
        `;
    } catch (error) {
        console.error('Error cargando estadísticas:', error);
    }
}

cargarEstadisticas();
</script>
@endsection
