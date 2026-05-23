<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h3>Registrar</h3>
    <form action="/registrar" model="post">
        <div><input name="nombre" type="text" placeholder="Juan Perez" required></div>
        <div><input name="correo" type="email" placeholder="test@test.com" required></div>
        <div><input name="fecha_nac" type="date" required></div>
        <div><input name="clave" type="password" placeholder="*******" required></div>
         <button>Registrarse</button>
    </form>
</body>

</html>
