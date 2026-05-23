<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Personajes</title>
</head>

<body>
    <header><span>Usuario</span><a href="/salir">Cerrar sesión</a></header>
    <hr>
    <a href="/agregar-personaje">Crear nuevo personaje </a>
    <section>
        @forelse ($personajes as $personaje)
            <article>
                <picture>
                    <img src="{{ $personaje->imagen }}" alt="{{ $personaje->nombre }}">
                </picture>
                <h3>{{ $personaje->nombre }}</h3>
                <h3>{{ $personaje->ki }}</h3>
                <h3>{{ $personaje->raza }}</h3>
            </article>
        @empty
            <h4>No existen personajes registrados</h4>
        @endforelse
    </section>
</body>

</html>
