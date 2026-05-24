@extends('layouts.app')

@section('titulo', 'Dragon Ball - Editar Personaje')

@section('contenido')
    <div class="max-w-2xl mx-auto">
        <a href="/personaje" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg mb-8 transition duration-300">
            ← Volver a Personajes
        </a>

        <div class="bg-gray-800 rounded-lg shadow-2xl p-8 border-4 border-red-600">
            <h3 class="text-4xl font-bold text-red-400 mb-8 text-center">Editar Personaje</h3>

            <form action="/personaje/{{ $personaje->id }}" method="post" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-yellow-300 font-bold mb-2">Nombre</label>
                    <input type="text" value="{{ $personaje->nombre }}" name="nombre"
                        class="w-full px-4 py-2 bg-gray-700 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400 @error('nombre') border-red-700 @enderror">
                    @error('nombre')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-yellow-300 font-bold mb-2">Imagen (URL)</label>
                    <input type="url" value="{{ $personaje->imagen }}" name="imagen"
                        class="w-full px-4 py-2 bg-gray-700 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400 @error('imagen') border-red-700 @enderror">
                    @error('imagen')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-yellow-300 font-bold mb-2">Ki</label>
                    <input type="text" value="{{ $personaje->ki }}" name="ki"
                        class="w-full px-4 py-2 bg-gray-700 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400 @error('ki') border-red-700 @enderror">
                    @error('ki')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-yellow-300 font-bold mb-2">Raza</label>
                    <input type="text" value="{{ $personaje->raza }}" name="raza"
                        class="w-full px-4 py-2 bg-gray-700 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400 @error('raza') border-red-700 @enderror">
                    @error('raza')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-yellow-300 font-bold mb-2">Descripción</label>
                    <textarea name="descripcion" rows="4"
                        class="w-full px-4 py-2 bg-gray-700 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400 @error('descripcion') border-red-700 @enderror">{{ $personaje->descripcion }}</textarea>
                    @error('descripcion')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-gray-900 font-bold py-3 rounded transition duration-300 text-lg">
                    ✏️ Editar Personaje
                </button>
            </form>
        </div>
    </div>
@endsection
