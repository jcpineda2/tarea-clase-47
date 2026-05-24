<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('titulo', 'Dragon Ball - Guerreros')</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-b from-indigo-950 via-gray-900 to-black min-h-screen flex flex-col">
    <header class="bg-gradient-to-r from-orange-700 to-red-700 shadow-lg border-b-4 border-yellow-500 sticky top-0 z-50">
        <nav class="max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
            <div>
                <a href="/personajes"
                    class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-yellow-400 hover:opacity-80 transition">
                    DRAGON BALL
                </a>
            </div>
            <div class="flex items-center gap-8">
                @if (auth()->check())
                    <span class="text-lg font-bold text-yellow-300">Bienvenido, {{ auth()->user()->name }}</span>
                    <a href="/salir"
                        class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-2 px-4 rounded transition duration-300">
                        Cerrar sesión
                    </a>
                @else
                    <a href="/login"
                        class="bg-gradient-to-r from-orange-500 to-yellow-400 hover:from-orange-600 hover:to-yellow-500 text-gray-900 font-bold py-2 px-4 rounded transition duration-300">
                        Iniciar sesión
                    </a>
                @endif
                <x-alert usuario="{{ auth()?->user()?->name }}">
                    Esto se guarda en $slot
                </x-alert>

            </div>
        </nav>
    </header>

    <main class="flex-grow">
        <div class="max-w-7xl mx-auto p-6">
            <!-- Mensajes de éxito -->
            @if (session('success'))
                <div
                    class="mb-6 bg-green-900/50 border-2 border-green-500 rounded-lg p-4 text-green-300 font-bold animate-pulse">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <!-- Mensajes de error -->
            @if (session('error'))
                <div class="mb-6 bg-red-900/50 border-2 border-red-500 rounded-lg p-4 text-red-300 font-bold">
                    ❌ {{ session('error') }}
                </div>
            @endif

            <!-- Errores de validación -->
            @if ($errors->any())
                <div class="mb-6 bg-red-900/50 border-2 border-red-500 rounded-lg p-4 space-y-2">
                    @foreach ($errors->all() as $error)
                        <p class="text-red-300 text-sm">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Botón para crear personaje -->
            @auth
                <a href="/agregar-personaje"
                    class="inline-block bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold py-3 px-6 rounded-lg mb-8 transition duration-300 shadow-lg">
                    ➕ Crear Nuevo Personaje
                </a>
            @endauth

            <!-- Contenido dinámico -->
            @yield('contenido')
        </div>
    </main>

    <footer class="bg-gradient-to-r from-orange-800 to-red-800 border-t-4 border-yellow-500 text-center py-4 mt-8">
        <p class="text-yellow-300 font-bold">© 2026 Dragon Ball - Todos los derechos reservados</p>
    </footer>
</body>

</html>
