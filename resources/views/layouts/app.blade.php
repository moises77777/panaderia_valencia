<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Panadería Valencia')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Suprimir warning de Tailwind CDN
        const originalWarn = console.warn;
        console.warn = function(...args) {
            if (args[0] && typeof args[0] === 'string' && args[0].includes('cdn.tailwindcss.com')) {
                return;
            }
            originalWarn.apply(console, args);
        };
        
        tailwind.config = {
            corePlugins: {
                preflight: false,
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #FAF3E0;
            color: #2E1B12;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px;
        }
        .navbar {
            background-color: #6B3E26;
            padding: 1rem;
        }
        .navbar a {
            color: #FAF3E0;
            margin-right: 1rem;
            text-decoration: none;
            font-weight: bold;
        }
        .navbar a:hover {
            color: #D9A441;
        }
        .btn {
            background: linear-gradient(135deg, #D9A441, #C68B2C);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            transition: background 0.3s ease;
        }
        .btn:hover {
            background: linear-gradient(135deg, #C68B2C, #D9A441);
        }
        .card {
            background-color: #FFF;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .btn-principal {
            background: linear-gradient(135deg, #059669, #047857);
            transition: all 0.2s;
            box-shadow: 0 2px 8px rgba(5,150,105,0.3);
        }
        .btn-principal:hover {
            background: linear-gradient(135deg, #047857, #065f46);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5,150,105,0.4);
        }
        .btn-editar {
            background: linear-gradient(135deg, #d97706, #b45309);
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(217,119,6,0.3);
        }
        .btn-editar:hover {
            background: linear-gradient(135deg, #b45309, #92400e);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(217,119,6,0.4);
        }
        .btn-eliminar {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            transition: all 0.2s;
            box-shadow: 0 2px 6px rgba(220,38,38,0.3);
        }
        .btn-eliminar:hover {
            background: linear-gradient(135deg, #b91c1c, #991b1b);
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(220,38,38,0.4);
        }
        .card-crema {
            background: linear-gradient(160deg, #fff5eb 0%, #ffe8d1 100%);
            border: 2px solid #92400e;
        }
        .input-cafe {
            background-color: #fffbf5;
            border: 2px solid #92400e;
        }
        input:focus, select:focus, textarea:focus {
            outline: none !important;
            border-color: #78350f !important;
            box-shadow: 0 0 0 2px rgba(120,53,15,0.2) !important;
        }
        .input-cafe:focus {
            outline: none;
            border-color: #78350f;
            box-shadow: 0 0 0 2px rgba(120,53,15,0.2);
        }
        a {
            text-decoration: none !important;
        }
        a:hover {
            text-decoration: none !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col" style="background-color: #FAF3E0;">
    <header class="p-2 md:p-3 shadow-md" style="background-color: #ffd966;">
        <div class="container mx-auto px-2 md:px-4">
            <div class="flex justify-between items-center">
                <!-- Menú hamburguesa (móvil) - IZQUIERDA -->
                <button id="menu-toggle" class="md:hidden p-2 rounded hover:bg-yellow-300 transition order-first" style="color: #78350f;">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Logo y título -->
                <div class="flex items-center gap-2 md:gap-4">
                    <img src="/logo.jpg" alt="Logo Panadería Valencia" class="h-10 w-10 md:h-12 md:w-12 rounded-full object-cover border-2" style="border-color: #78350f;">
                    <h1 class="text-base md:text-2xl font-bold" style="color: #78350f;">Panadería Valencia</h1>
                </div>

                <!-- Espacio vacío en móvil para centrar logo -->
                <div class="md:hidden w-10"></div>

                <!-- Navegación desktop -->
                <div class="hidden md:flex items-center gap-4">
                    <nav class="flex gap-3">
                        <a href="/" class="px-3 py-1 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Inicio</a>
                        <a href="/terminal" class="px-3 py-1 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Terminal</a>
                        @auth
                            @if(auth()->user()->role === 'jefe')
                                <a href="/admin" class="px-3 py-1 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Admin</a>
                            @endif
                            @if(auth()->user()->role === 'cajera')
                                <a href="/mis-ventas" class="px-3 py-1 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Mis Ventas</a>
                            @endif
                            <a href="/perfil" class="px-3 py-1 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Perfil</a>
                        @endauth
                    </nav>
                    <div>
                        @auth
                            <span class="mr-3 text-sm" style="color: #78350f;">Hola, {{ auth()->user()->name }}</span>
                            <form action="/logout" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded text-white btn-eliminar text-sm">
                                    Cerrar Sesión
                                </button>
                            </form>
                        @else
                            <a href="/login" class="px-4 py-2 rounded text-white btn-principal text-sm">
                                Iniciar Sesión
                            </a>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Menú móvil (desplegable) -->
            <div id="mobile-menu" class="hidden md:hidden mt-3 pb-2">
                <nav class="flex flex-col gap-2">
                    <a href="/" class="px-4 py-2 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Inicio</a>
                    <a href="/terminal" class="px-4 py-2 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Terminal</a>
                    @auth
                        @if(auth()->user()->role === 'jefe')
                            <a href="/admin" class="px-4 py-2 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Admin</a>
                        @endif
                        @if(auth()->user()->role === 'cajera')
                            <a href="/mis-ventas" class="px-4 py-2 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Mis Ventas</a>
                        @endif
                        <a href="/perfil" class="px-4 py-2 rounded hover:bg-yellow-300 transition" style="color: #78350f;">Perfil</a>
                        <div class="border-t pt-2 mt-2" style="border-color: #78350f;">
                            <p class="px-4 py-1 text-sm" style="color: #78350f;">Hola, {{ auth()->user()->name }}</p>
                            <form action="/logout" method="POST" class="px-4">
                                @csrf
                                <button type="submit" class="w-full mt-2 px-4 py-2 rounded text-white btn-eliminar text-sm">
                                    Cerrar Sesión
                                </button>
                            </form>
                        </div>
                    @else
                        <a href="/login" class="mx-4 mt-2 px-4 py-2 rounded text-white btn-principal text-center">
                            Iniciar Sesión
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <script>
        // Toggle menú móvil
        document.getElementById('menu-toggle')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });

        // Cerrar menú al hacer clic en un enlace
        document.querySelectorAll('#mobile-menu a').forEach(link => {
            link.addEventListener('click', function() {
                document.getElementById('mobile-menu').classList.add('hidden');
            });
        });
    </script>
    
    <main class="container mx-auto px-2 py-3 md:p-4 flex-grow">
        @if(session('success'))
            <div class="mb-3 md:mb-4 p-3 md:p-4 rounded-lg bg-green-100 border-2 border-green-500 text-green-800 text-sm md:text-base">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-3 md:mb-4 p-3 md:p-4 rounded-lg bg-red-100 border-2 border-red-500 text-red-800 text-sm md:text-base">
                {{ session('error') }}
            </div>
        @endif
        
        @yield('contenido')
    </main>
    
    <footer class="p-2 mt-auto" style="background-color: #ffd966;">
        <div class="container mx-auto text-center text-sm" style="color: #78350f;">
            Panadería Valencia - 2026
        </div>
    </footer>
    
    @yield('scripts')
</body>
</html>
