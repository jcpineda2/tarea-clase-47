@extends('layouts.app')

@section('titulo', 'Dragon Ball - Personajes')

@section('contenido')
    <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($personajes as $personaje)
            <article class="bg-gray-800 rounded-lg overflow-hidden shadow-2xl border-2 border-yellow-500 hover:border-yellow-300 hover:shadow-yellow-500/50 transition duration-300 transform hover:scale-105">
                <picture>
                    <img src="{{ $personaje->imagen }}" alt="{{ $personaje->nombre }}" class="w-full h-64 object-cover">
                </picture>
                <div class="p-6">
                    <a href="/personaje/{{ $personaje->id }}" class="text-2xl font-bold text-yellow-400 mb-3 hover:text-yellow-300 transition">
                        {{ $personaje->nombre }}
                    </a>
                    <div class="space-y-2 text-orange-300 mb-4">
                        <p><span class="font-bold text-red-400">Ki:</span> {{ $personaje->ki }}</p>
                        <p><span class="font-bold text-red-400">Raza:</span> {{ $personaje->raza }}</p>
                    </div>
                    <p class="text-gray-300 text-sm line-clamp-3">{{ $personaje->descripcion }}</p>

                    @if (auth()->check() && auth()->user()->id === $personaje->user_id)
                        <div class="flex gap-2 mt-4">
                            <a href="/editar-personaje/{{ $personaje->id }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded text-center text-sm transition">
                                ✏️ Editar
                            </a>
                            <form action="/personaje/{{ $personaje->id }}" method="POST" class="flex-1" onsubmit="return confirm('¿Eliminar?');">
                                @csrf
                                @method('DELETE')
                                <button class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 rounded text-sm transition">
                                    🗑️ Eliminar
                                </button>
                            </form>
                        </div>
                    @endif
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
@endsection
