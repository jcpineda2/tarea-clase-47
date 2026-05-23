<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width= , initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h3>Agregar nuevo personaje</h3>
    <form action="/personaje" method="post">
        @csrf
        <input type="text" name="nombre">
        <input type="url" name="imagen">
        <input type="text" name="ki">
        <input type="text" name="raza">
        <input type="text" name="descripcion">
        <button>Agregar Personaje</button>
    </form>
</body>

</html>
