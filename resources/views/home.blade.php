<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio</title>
    <link rel="icon" href="{{ secure_asset('images/Icono/Star.png') }}" type="image/png">
    <link rel="stylesheet" href="/css/inicio.css?v=5">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>
    <nav class="navbar">
        <div class="nav-left">
            <a href="/inicio" class="nav-btn">INICIO</a>
            @auth
                <a href="/jugar" class="nav-btn">JUGAR</a>
            @else
                <a href="#" class="nav-btn" onclick="document.getElementById('modal-login').style.display='flex'; return false;">JUGAR</a>
            @endauth
            <a href="/reglas" class="nav-btn">REGLAS</a>
        </div>

        <div class="nav-right">
            @auth
                <a href="/perfil" class="auth-btn user-info">
                    @if(Auth::user()->profile_photo)
                        <img src="{{ secure_asset('storage/' . Auth::user()->profile_photo) }}" class="nav-avatar">
                    @else
                        <span class="nav-avatar-placeholder">&#128100;</span>
                    @endif
                    {{ Auth::user()->username }}
                </a>
                <form action="{{ route('logout') }}" method="POST" style="margin:0">
                    @csrf
                    <button type="submit" class="auth-btn">Cerrar Sesi&oacute;n</button>
                </form>
            @else
                <a href="/login" class="auth-btn">Iniciar Sesi&oacute;n</a>
                <a href="/registro" class="auth-btn">Registrarse</a>
            @endauth
            <button id="dark-toggle" class="auth-btn" title="Modo oscuro">&#127769;</button>
        </div>
    </nav>

    <div class="content">
        @yield('content')
    </div>
@stack('scripts')
</body>

<footer>
    <p>&copy; {{ date('Y') }} Proyecto hecho por Miquel Martinez</p>
</footer>

<div class="modal-overlay" id="modal-login" onclick="if(event.target===this) this.style.display='none'">
    <div class="modal-box" style="position:relative">
        <button class="modal-close" onclick="document.getElementById('modal-login').style.display='none'">&times;</button>
        <h3>&#127183; &iexcl;Quieres jugar?</h3>
        <p>Necesitas una cuenta para acceder a las partidas.</p>
        <div class="modal-btns">
            <a href="/login" class="btn">Iniciar Sesi&oacute;n</a>
            <a href="/registro" class="btn">Registrarse</a>
        </div>
    </div>
</div>

<script>
    const toggle = document.getElementById('dark-toggle');
    const body = document.body;

    if (localStorage.getItem('darkMode') === 'on') {
        body.classList.add('dark');
        toggle.textContent = '☀️';
    }

    toggle.addEventListener('click', () => {
        body.classList.toggle('dark');
        const isDark = body.classList.contains('dark');
        localStorage.setItem('darkMode', isDark ? 'on' : 'off');
        toggle.textContent = isDark ? '☀️' : '🌙';
    });
</script>

</html>