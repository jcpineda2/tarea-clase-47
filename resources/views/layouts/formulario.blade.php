<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield("accion", "Pagina Administrativa")</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-b from-red-900 via-orange-800 to-yellow-900 min-h-screen p-6">
    <div class="max-w-2xl mx-auto bg-gray-900 rounded-lg shadow-2xl p-8 border-4 border-red-600">
        <h3 class="text-4xl font-bold text-red-400 mb-8 text-center">Editar Personaje</h3>
        @if ($errors->any())
            <div class="bg-red-900/50 border-2 border-red-500 rounded-lg p-4 space-y-2 mb-6">
                @foreach ($errors->all() as $error)
                    <p class="text-red-300 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form action="/personaje/{{ $personaje->id }}" method="post" class="space-y-6">
            @auth
                @method('PUT')
                @csrf
            @endauth
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Nombre</label>
                <input required type="text" value="{{ $personaje->nombre }}" name="nombre"
                    class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Imagen (URL)</label>
                <input required type="url" value="{{ $personaje->imagen }}"name="imagen"
                    class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Ki</label>
                <input required type="text" value="{{ $personaje->ki }}"name="ki"
                    class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Raza</label>
                <input required type="text" value="{{ $personaje->raza }}"name="raza"
                    class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Descripción</label>
                <textarea required name="descripcion" rows="4"
                    class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
                {{ $personaje->descripcion }}
                </textarea>
            </div>
            <button
                class="w-full bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-gray-900 font-bold py-3 rounded transition duration-300 text-lg">
                Editar Personaje
            </button>
        </form>
    </div>
</body>

</html>
