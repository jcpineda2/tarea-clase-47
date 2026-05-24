<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dragon Ball - Personajes</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-b from-indigo-950 via-gray-900 to-black min-h-screen">
    <header class="bg-gradient-to-r from-orange-700 to-red-700 shadow-lg border-b-4 border-yellow-500 p-4">
        <nav class="max-w-7x1 mx-auto px-6 py-6 flex items-center justify-between">
            <div>
                <h1
                    class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-yellow-400">
                    DRAGON BALL</h1>
            </div>
            <div class="flex items-center gap-8">
                @if (auth()->check())
                    <span class="text-2xl font-bold text-yellow-300">{{ auth()->user()->name }}</span>
                    <a href="/salir"
                        class="bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white"></a>
                @else
                    <a href="/login"
                        class="bg-gradient-to-r from-orange-500 to-yellow-400 hover:from-orange-600 hover:to-yellow-500">
                        Iniciar sesión
                    </a>
                @endif
            </div>
        </nav>
    </header>

    <div class="max-w-7xl mx-auto p-6">
        @auth
            <a href="/agregar-personaje"
                class="inline-block bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-bold py-3 px-6 rounded-lg mb-8 transition duration-300">
                ➕ Crear Nuevo Personaje
            </a>
        @endauth

        <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($personajes as $personaje)
                <article
                    class="bg-gray-800 rounded-lg overflow-hidden shadow-2xl border-2 border-yellow-500 hover:border-yellow-300 hover:shadow-yellow-500/50 transition duration-300 transform hover:scale-105">
                    <div class="flex gap-3">
                        @if (auth()->check())
                            <form action="/personaje/{{ $personaje->id }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button
                                    class="z-50 inline-block bg-gradient-to-r from-red-600 to-emerald-600 hover:from-green-700 hover:to-red-700 text-white font-bold py-3 px-6 rounded-lg mb-8 transition duration-300">Eliminar</button>
                            </form>
                        @endif
                        @if (auth()->check())
                            <a href="/editar-personaje/{{ $personaje->id }}"
                                class="z-50 inline-block bg-gradient-to-r from-red-600 to-emerald-600 hover:from-green-700 hover:to-red-700 text-white font-bold py-3 px-6 rounded-lg mb-8 transition duration-300">Editar
                            </a>
                        @endif
                    </div>
                    <picture>
                        <img src="{{ $personaje->imagen }}" alt="{{ $personaje->nombre }}"
                            class=" m-auto h-64 object-cover">
                    </picture>
                    <div class="p-6">
                        <h3 class="text-2xl font-bold text-yellow-400 mb-3">{{ $personaje->nombre }}</h3>
                        <div class="space-y-2 text-orange-300">
                            <p><span class="font-bold text-red-400">Ki:</span> {{ $personaje->ki }}</p>
                            <p><span class="font-bold text-red-400">Raza:</span> {{ $personaje->raza }}</p>
                        </div>
                        <p class="text-gray-300 mt-4 text-sm">{{ $personaje->descripcion }}</p>
                    </div>
                </article>
            @empty
                <div class="col-span-full flex items-center justify-center py-20">
                    <h4 class="text-3xl font-bold text-yellow-400 text-center">
                        ⚠️ No existen personajes registrados
                    </h4>
                </div>
            @endforelse
        </section>
    </div>
</body>

</html>
