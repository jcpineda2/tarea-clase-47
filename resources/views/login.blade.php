<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dragon Ball - Iniciar Sesión</title>
    @vite('resources/css/app.css')
</head>

<body
    class="bg-gradient-to-b from-orange-900 via-orange-800 to-yellow-900 min-h-screen flex items-center justify-center">
    <div class="bg-gray-900 rounded-lg shadow-2xl p-8 w-full max-w-md border-4 border-yellow-500">
        <h3 class="text-3xl font-bold text-yellow-400 mb-6 text-center">Iniciar Sesión</h3>
        @if ($errors->any())
            <div class="bg-red-900/50 border-2 border-red-500 rounded-lg p-4 space-y-2 mb-6">
                @foreach ($errors->all() as $error)
                    <p class="text-red-300 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif
        <form action="/auth" method="post" class="space-y-4">
            @csrf
            <div>
                <input name="email" type="email" placeholder="test@test.com"
                    class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-orange-500 rounded focus:outline-none focus:border-yellow-400 placeholder-gray-500">
            </div>
            <div>
                <input name="password" type="password" placeholder="*******"
                    class="w-full px-4 py-2 bg-gray-800 text-yellow-300 border-2 border-orange-500 rounded focus:outline-none focus:border-yellow-400 placeholder-gray-500">
            </div>
            <button
                class="w-full bg-gradient-to-r from-orange-600 to-yellow-500 hover:from-orange-700 hover:to-yellow-600 text-gray-900 font-bold py-2 rounded transition duration-300 mt-6">
                Iniciar Sesión
            </button>
        </form>
    </div>
</body>

</html>
