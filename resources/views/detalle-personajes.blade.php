<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dragon Ball - {{ $personaje->name }}</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-b from-indigo-950 via-gray-900 to-black min-h-screen">
    <header class="bg-gradient-to-r from-orange-700 to-red-700 shadow-lg border-b-4 border-yellow-500 p-4">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <div>
                <a href="/personajes" class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-yellow-400 hover:opacity-80 transition">
                    DRAGON BALL
                </a>
            </div>
            <div class="flex items-center gap-8">
                @if (auth()->check())
                    <span class="text-2xl font-bold text-yellow-300">{{ auth()->user()->name }}</span>
                    <a href="/salir" class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-2 px-4 rounded transition duration-300">
                        Cerrar sesión
                    </a>
                @else
                    <a href="/login" class="bg-gradient-to-r from-orange-500 to-yellow-400 hover:from-orange-600 hover:to-yellow-500 text-gray-900 font-bold py-2 px-4 rounded transition duration-300">
                        Iniciar sesión
                    </a>
                @endif
            </div>
        </nav>
    </header>

    <div class="max-w-5xl mx-auto p-6">
        <a href="/personaje" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg mb-8 transition duration-300">
            ← Volver a Personajes
        </a>

        <article class="bg-gray-800 rounded-lg overflow-hidden shadow-2xl border-4 border-yellow-500">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">
                <!-- Imagen del personaje -->
                <div class="flex items-center justify-center">
                    <picture>
                        <img src="{{ $personaje->imagen }}" alt="{{ $personaje->name }}"
                            class="rounded-lg shadow-2xl border-2 border-yellow-400 w-full h-auto object-cover max-h-96">
                    </picture>
                </div>

                <!-- Detalles del personaje -->
                <div class="space-y-6">
                    <div>
                        <h1 class="text-5xl font-black text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-orange-400 mb-2">
                            {{ $personaje->name }}
                        </h1>
                        <div class="h-1 w-24 bg-gradient-to-r from-red-500 to-orange-500 rounded"></div>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-gray-700 rounded-lg p-4 border-l-4 border-red-500">
                            <p class="text-gray-400 text-sm uppercase tracking-wide">Ki / Poder</p>
                            <p class="text-3xl font-bold text-yellow-300">{{ $personaje->ki }}</p>
                        </div>

                        <div class="bg-gray-700 rounded-lg p-4 border-l-4 border-blue-500">
                            <p class="text-gray-400 text-sm uppercase tracking-wide">Raza</p>
                            <p class="text-2xl font-bold text-blue-300">{{ $personaje->raza }}</p>
                        </div>
                    </div>

                    <div class="bg-gray-700 rounded-lg p-4 border-l-4 border-purple-500">
                        <p class="text-gray-400 text-sm uppercase tracking-wide mb-2">Descripción</p>
                        <p class="text-gray-200 text-lg leading-relaxed">{{ $personaje->descripcion }}</p>
                    </div>

                    <!-- Botones de acción -->
                    @if (auth()->check() && auth()->user()->id === $personaje->user_id)
                        <div class="flex gap-4 pt-4">
                            <a href="/personaje/{{ $personaje->id }}/editar"
                                class="flex-1 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold py-3 rounded-lg transition duration-300 text-center">
                                ✏️ Editar
                            </a>
                            <form action="/personaje/{{ $personaje->id }}" method="POST" class="flex-1" onsubmit="return confirm('¿Estás seguro de que deseas eliminar este personaje?');">
                                @csrf
                                @method('DELETE')
                                <button class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-bold py-3 rounded-lg transition duration-300">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </article>
    </div>
</body>

</html>
