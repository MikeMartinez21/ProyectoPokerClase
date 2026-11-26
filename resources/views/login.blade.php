@extends('home')

@section('content')

<div class="form-card">
    <h2>Iniciar Sesión</h2>

    @error('login')
        <div class="error-msg">{{ $message }}</div>
    @enderror

    <form id="loginForm" action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="Usuario">Nombre de usuario</label>
            <input type="text" id="Usuario" name="Usuario" value="{{ old('Usuario') }}" required>
        </div>

        <div class="form-group">
            <label for="Contraseña">Contraseña</label>
            <input type="password" id="Contraseña" name="Contraseña" required>
        </div>

        <button type="submit" class="btn" style="width:100%; padding:12px; margin-top:8px;">INICIAR SESIÓN</button>
    </form>
</div>

@endsection
