<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h3>Iniciar sesión</h3>
    <form action="/auth" model="post">
        <div><input name="correo" type="email" placeholder="test@test.com"></div>
        <div><input name="clave" type="password" placeholder="*******"></div>
        <button>Iniciar sesión</button>
    </form>
</body>

</html>
