@extends('layouts.app')

@section('titulo', 'Mi Perfil - Panadería Valencia')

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
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl md:text-4xl font-bold mb-4 md:mb-8" style="color: #78350f;">Mi Perfil</h1>

    <div class="card-crema rounded-lg p-4 md:p-8">
        <form method="POST" action="/perfil">
            @csrf
            @method('PUT')

            <div class="mb-4 md:mb-6">
                <label for="name" class="block mb-2 font-bold text-sm md:text-base" style="color: #78350f;">Nombre</label>
                <input type="text" id="name" name="name" value="{{ auth()->user()->name }}" required
                       class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base">
                @error('name')
                    <p class="text-red-600 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-6">
                <label for="username" class="block mb-2 font-bold text-sm md:text-base" style="color: #78350f;">Usuario</label>
                <input type="text" id="username" value="{{ auth()->user()->username }}" disabled
                       class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg bg-gray-200 border-2 border-gray-400 text-sm md:text-base">
                <p class="text-xs md:text-sm mt-1" style="color: #92400e;">El usuario no se puede cambiar</p>
            </div>

            <div class="mb-4 md:mb-6">
                <label for="role" class="block mb-2 font-bold text-sm md:text-base" style="color: #78350f;">Rol</label>
                <input type="text" id="role" value="{{ auth()->user()->role }}" disabled
                       class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg bg-gray-200 border-2 border-gray-400 text-sm md:text-base">
            </div>

            <hr class="my-4 md:my-6" style="border-color: #92400e;">

            <h3 class="text-lg md:text-xl font-bold mb-3 md:mb-4" style="color: #78350f;">Cambiar Contraseña</h3>

            <div class="mb-4 md:mb-6">
                <label for="password" class="block mb-2 font-bold text-sm md:text-base" style="color: #78350f;">Nueva Contraseña</label>
                <input type="password" id="password" name="password"
                       class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base">
                <p class="text-xs md:text-sm mt-1" style="color: #92400e;">Deja en blanco si no deseas cambiarla</p>
                @error('password')
                    <p class="text-red-600 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-6">
                <label for="password_confirmation" class="block mb-2 font-bold text-sm md:text-base" style="color: #78350f;">Confirmar Contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="w-full px-3 py-2 md:px-4 md:py-2 rounded-lg input-cafe text-sm md:text-base">
            </div>

            <button type="submit" class="w-full py-2 md:py-3 rounded-lg text-white font-bold btn-principal text-sm md:text-base">
                Guardar Cambios
            </button>
        </form>
    </div>
</div>
@endsection
