<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dragon Ball - Agregar Personaje</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-b from-red-900 via-orange-800 to-yellow-900 min-h-screen p-6">
    <div class="max-w-2xl mx-auto bg-gray-900 rounded-lg shadow-2xl p-8 border-4 border-red-600">
        <h3 class="text-4xl font-bold text-red-400 mb-8 text-center">Agregar Nuevo Personaje</h3>
        <form action="/personaje" method="post" class="space-y-6">
            @csrf
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Nombre</label>
                <input type="text" name="nombre" class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Imagen (URL)</label>
                <input type="url" name="imagen" class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Ki</label>
                <input type="text" name="ki" class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Raza</label>
                <input type="text" name="raza" class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400">
            </div>
            <div>
                <label class="block text-yellow-300 font-bold mb-2">Descripción</label>
                <textarea name="descripcion" rows="4" class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-red-500 rounded focus:outline-none focus:border-yellow-400"></textarea>
            </div>
            <button class="w-full bg-gradient-to-r from-red-600 to-orange-600 hover:from-red-700 hover:to-orange-700 text-gray-900 font-bold py-3 rounded transition duration-300 text-lg">
                Agregar Personaje
            </button>
        </form>
    </div>
</body>

</html>
