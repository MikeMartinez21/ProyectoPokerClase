<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
    <link rel="icon" href="{{ secure_asset('images/Icono/Star.png') }}" type="image/png">
    <link rel="stylesheet" href="/css/inicio.css?v=1">
</head>

<body>
    <nav class="navbar">
        <div class="nav-left">
            <a href="/inicio" class="nav-btn">INICIO</a>
            <a href="/jugar" class="nav-btn">JUGAR</a>
            <a href="/reglas" class="nav-btn">REGLAS</a>
        </div>

        <div class="nav-right">
            <a href="/perfil" class="auth-btn">Perfil</a>
        </div>
    </nav>

    <div class="content">
        @yield('content')
    </div>

</body>

<footer>
    <p>&copy; {{ date('Y') }} Projecto hecho por Miquel Martinez</p>
</footer>

</html>