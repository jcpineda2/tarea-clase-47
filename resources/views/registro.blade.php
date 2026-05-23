<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dragon Ball - Registro</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gradient-to-b from-blue-900 via-purple-900 to-indigo-900 min-h-screen flex items-center justify-center">
    <div class="bg-gray-900 rounded-lg shadow-2xl p-8 w-full max-w-md border-4 border-blue-400">
        <h3 class="text-3xl font-bold text-blue-300 mb-6 text-center">Registrar</h3>
        @if ($errors->any())
            <div class="bg-red-900/50 border-2 border-red-500 rounded-lg p-4 space-y-2 mb-6">
                @foreach ($errors->all() as $error)
                    <p class="text-red-300 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form action="/registro" method="post" class="space-y-4">
            @csrf
            <div>
                <input name="name" type="text" placeholder="Juan Perez" required
                    class="w-full px-4 py-2 bg-gray-800 text-blue-200 border-2 border-blue-500 rounded focus:outline-none focus:border-blue-300 placeholder-gray-500">
            </div>
            <div>
                <input name="email" type="email" placeholder="test@test.com" required
                    class="w-full px-4 py-2 bg-gray-800 text-blue-200 border-2 border-blue-500 rounded focus:outline-none focus:border-blue-300 placeholder-gray-500">
            </div>
            <div>
                <input name="fecha_nac" type="date" required
                    class="w-full px-4 py-2 bg-gray-800 text-blue-200 border-2 border-blue-500 rounded focus:outline-none focus:border-blue-300">
            </div>
            <div>
                <input name="password" type="password" placeholder="*******" required
                    class="w-full px-4 py-2 bg-gray-800 text-blue-200 border-2 border-blue-500 rounded focus:outline-none focus:border-blue-300 placeholder-gray-500">
            </div>
            <button
                class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-2 rounded transition duration-300 mt-6">
                Registrarse
            </button>
        </form>
    </div>
</body>

</html>
