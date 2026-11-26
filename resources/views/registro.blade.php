@extends('home')

@section('content')

<div class="form-card">
    <h2>Crear cuenta</h2>

    @if ($errors->any())
        <div class="error-msg">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form id="registroForm" action="{{ route('registro.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
            </div>
            <div class="form-group">
                <label for="apellido">Apellido</label>
                <input type="text" id="apellido" name="apellido" value="{{ old('apellido') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="tel" id="telefono" name="telefono" value="{{ old('telefono') }}" required>
            </div>
            <div class="form-group">
                <label for="Fecha">Fecha de nacimiento</label>
                <input type="date" id="Fecha" name="Fecha" value="{{ old('Fecha') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Sexo</label>
            <div class="radio-group">
                <label><input type="radio" name="Sexo" value="Masculino" {{ old('Sexo') == 'Masculino' ? 'checked' : '' }}> Masculino</label>
                <label><input type="radio" name="Sexo" value="Femenino" {{ old('Sexo') == 'Femenino' ? 'checked' : '' }}> Femenino</label>
            </div>
        </div>

        <div class="form-group">
            <label for="Usuario">Nombre de usuario</label>
            <input type="text" id="Usuario" name="Usuario" value="{{ old('Usuario') }}" required>
        </div>

        <div class="form-group">
            <label for="Contraseña">Contraseña</label>
            <input type="password" id="Contraseña" name="Contraseña" required>
        </div>

        <div class="form-group">
            <label for="ConfirmarContraseña">Confirmar contraseña</label>
            <input type="password" id="ConfirmarContraseña" name="ConfirmarContr" required>
        </div>

        <span id="error" class="error-msg"></span>

        <button type="submit" id="enviar" class="btn" style="width:100%; padding:12px; margin-top:8px;">REGISTRARSE</button>
    </form>
</div>

<script>
document.getElementById("enviar").addEventListener("click", function(event) {
    let password = document.getElementById("Contraseña");
    let confirmPassword = document.getElementById("ConfirmarContraseña");
    let error = document.getElementById("error");

    if (password.value !== confirmPassword.value) {
        event.preventDefault();
        error.textContent = "Las contraseñas no coinciden";
    }
});
</script>

@endsection
