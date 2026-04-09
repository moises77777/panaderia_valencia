@extends('layouts.app')

@section('titulo', 'Login - Panadería Valencia')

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
<div class="min-h-[80vh] flex items-center justify-center px-2">
    <div class="w-full max-w-md">
        <div class="card-crema rounded-lg shadow-lg p-4 md:p-8">
            <h2 class="text-2xl md:text-3xl font-bold text-center mb-4 md:mb-6" style="color: #78350f;">Panadería Valencia</h2>
            
            <div id="seleccion-tipo" class="space-y-3 md:space-y-4">
                <button onclick="mostrarFormularioPersonal()" class="w-full py-3 md:py-4 rounded-lg text-white text-lg md:text-xl font-bold btn-principal">
                    Soy Personal
                </button>
                <a href="/terminal" class="block w-full py-3 md:py-4 rounded-lg text-white text-lg md:text-xl font-bold text-center btn-editar">
                    Soy Cliente
                </a>
                <a href="/" class="block text-center mt-3 md:mt-4 hover:underline text-sm md:text-base" style="color: #78350f;">
                    ← Volver al inicio
                </a>
            </div>

            <form id="formulario-login" method="POST" action="/login" class="hidden">
                @csrf
                <div class="mb-3 md:mb-4">
                    <label for="username" class="block mb-2 font-bold text-sm md:text-base" style="color: #78350f;">Usuario</label>
                    <input type="text" id="username" name="username" required
                           class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base"
                           value="{{ old('username') }}">
                    @error('username')
                        <p class="text-red-600 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4 md:mb-6">
                    <label for="password" class="block mb-2 font-bold text-sm md:text-base" style="color: #78350f;">Contraseña</label>
                    <input type="password" id="password" name="password" required
                           class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base">
                    @error('password')
                        <p class="text-red-600 text-xs md:text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full py-2 md:py-3 rounded-lg text-white font-bold btn-principal text-sm md:text-base">
                    Iniciar Sesión
                </button>

                <button type="button" onclick="volverSeleccion()" class="w-full mt-2 md:mt-3 py-2 text-center hover:underline text-sm md:text-base" style="color: #78350f;">
                    ← Volver
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function mostrarFormularioPersonal() {
        document.getElementById('seleccion-tipo').classList.add('hidden');
        document.getElementById('formulario-login').classList.remove('hidden');
    }

    function volverSeleccion() {
        document.getElementById('formulario-login').classList.add('hidden');
        document.getElementById('seleccion-tipo').classList.remove('hidden');
    }

    @if($errors->any())
        mostrarFormularioPersonal();
    @endif
</script>
@endsection
