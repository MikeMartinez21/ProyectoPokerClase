<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página Inicial</title>
    <link rel="stylesheet" href="/css/inicio.css?v=1">
</head>
<body class="welcome-body">

    <a href="{{ route('home') }}">
        <img src="{{ secure_asset('images/Star.png') }}" alt="Logo" class="logo">
    </a>

</body>
</html>
