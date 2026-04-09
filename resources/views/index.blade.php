@extends('layouts.app')

@section('titulo', 'Inicio - Panadería Valencia')

@section('contenido')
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
<div class="text-center py-4 md:py-8 px-2">
    <h1 class="text-3xl md:text-5xl font-bold mb-3 md:mb-4" style="color: #78350f;">Bienvenido a Panadería Valencia</h1>
    <p class="text-base md:text-xl mb-6 md:mb-8" style="color: #92400e;">El mejor pan artesanal de la ciudad</p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 max-w-4xl mx-auto mb-6 md:mb-8">
        <a href="/terminal" class="card-crema rounded-lg p-6 md:p-8 hover:shadow-xl transition">
            <h2 class="text-xl md:text-2xl font-bold mb-2" style="color: #78350f;">Terminal de Ventas</h2>
            <p class="text-sm md:text-base" style="color: #92400e;">Realiza tu compra aquí</p>
        </a>

        @auth
            @if(auth()->user()->role === 'jefe')
                <a href="/admin" class="card-crema rounded-lg p-6 md:p-8 hover:shadow-xl transition">
                    <h2 class="text-xl md:text-2xl font-bold mb-2" style="color: #78350f;">Panel de Administración</h2>
                    <p class="text-sm md:text-base" style="color: #92400e;">Gestiona tu panadería</p>
                </a>
            @endif
        @else
            <a href="/login" class="card-crema rounded-lg p-6 md:p-8 hover:shadow-xl transition">
                <h2 class="text-xl md:text-2xl font-bold mb-2" style="color: #78350f;">Acceso Personal</h2>
                <p class="text-sm md:text-base" style="color: #92400e;">Inicia sesión como empleado</p>
            </a>
        @endauth
    </div>

    <div id="estadisticas" class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4 max-w-4xl mx-auto">
        <!-- Las estadísticas se cargarán aquí -->
    </div>
</div>

<script>
    async function cargarEstadisticas() {
        try {
            const response = await fetch('/api/estadisticas');
            if (response.ok) {
                const stats = await response.json();
                const container = document.getElementById('estadisticas');
                container.innerHTML = `
                    <div class="card-crema rounded-lg p-3 md:p-4">
                        <div class="text-xl md:text-2xl font-bold" style="color: #78350f;">${stats.total_clientes}</div>
                        <div class="text-xs md:text-sm" style="color: #92400e;">Clientes</div>
                    </div>
                    <div class="card-crema rounded-lg p-3 md:p-4">
                        <div class="text-xl md:text-2xl font-bold" style="color: #78350f;">${stats.total_empleados}</div>
                        <div class="text-xs md:text-sm" style="color: #92400e;">Empleados</div>
                    </div>
                    <div class="card-crema rounded-lg p-3 md:p-4">
                        <div class="text-xl md:text-2xl font-bold" style="color: #78350f;">${stats.total_productos}</div>
                        <div class="text-xs md:text-sm" style="color: #92400e;">Productos</div>
                    </div>
                    <div class="card-crema rounded-lg p-3 md:p-4">
                        <div class="text-xl md:text-2xl font-bold" style="color: #78350f;">${stats.total_materias_primas}</div>
                        <div class="text-xs md:text-sm" style="color: #92400e;">Materias Primas</div>
                    </div>
                    <div class="card-crema rounded-lg p-3 md:p-4">
                        <div class="text-xl md:text-2xl font-bold" style="color: #78350f;">${stats.total_ventas}</div>
                        <div class="text-xs md:text-sm" style="color: #92400e;">Ventas</div>
                    </div>
                    <div class="card-crema rounded-lg p-3 md:p-4">
                        <div class="text-xl md:text-2xl font-bold" style="color: #78350f;">${stats.total_compras}</div>
                        <div class="text-xs md:text-sm" style="color: #92400e;">Compras</div>
                    </div>
                `;
            }
        } catch (error) {
            console.error('Error cargando estadísticas:', error);
        }
    }

    @auth
        cargarEstadisticas();
    @endauth
</script>
@endsection
