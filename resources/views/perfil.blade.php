@extends('home')

@section('content')

<div class="perfil-page">

    {{-- Cabecera --}}
    <div class="perfil-header">
        @if($player['profile_photo'] ?? null)
            <img src="{{ secure_asset('storage/' . $player['profile_photo']) }}" alt="Foto de perfil">
        @else
            <div class="avatar-placeholder">&#128100;</div>
        @endif
        <div class="perfil-header-info">
            <h2>{{ $player['username'] }}</h2>
            <p style="margin:0; color:#888; font-size:0.85rem;">{{ $player['name'] }} {{ $player['surname'] }}</p>
            @if($player['email_verified_at'] ?? null)
                <span class="verified">&#10003; Cuenta verificada</span>
            @else
                <span class="not-verified">&#10007; Cuenta no verificada</span>
            @endif
        </div>
    </div>

    {{-- Tabs --}}
    <div class="tabs">
        <button class="tab-btn active" onclick="switchTab('saldo', this)">&#129689; Saldo</button>
        <button class="tab-btn" onclick="switchTab('datos', this)">&#128100; Datos personales</button>
        <button class="tab-btn" onclick="switchTab('historial', this)">&#128196; Historial</button>
    </div>

    {{-- Panel: Saldo --}}
    <div class="tab-panel active" id="tab-saldo">
        <div class="card">
            <div class="saldo-display">
                <div class="saldo-num">{{ number_format($player['chips'] ?? 0, 0, ',', '.') }}</div>
                <div class="saldo-label">fichas disponibles</div>
            </div>
        </div>
    </div>

    {{-- Panel: Datos personales --}}
    <div class="tab-panel" id="tab-datos">
        <div class="card">

            @if(session('success'))
                <div class="success-msg">&#10003; {{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="error-msg">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data" id="perfilForm">
                @csrf
                @method('PUT')

                <div class="foto-preview">
                    @if($player['profile_photo'] ?? null)
                        <img src="{{ secure_asset('storage/' . $player['profile_photo']) }}" alt="Foto">
                    @else
                        <div class="avatar-sm">&#128100;</div>
                    @endif
                    <div class="form-group" style="flex:1">
                        <label>Foto de perfil</label>
                        <input type="file" name="profile_photo" accept="image/*" disabled id="input-foto">
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="name" value="{{ old('name', $player['name']) }}" disabled required>
                    </div>
                    <div class="form-group">
                        <label>Apellido</label>
                        <input type="text" value="{{ $player['surname'] }}" disabled>
                    </div>
                    <div class="form-group full">
                        <label>Correo electr&oacute;nico</label>
                        <input type="email" value="{{ $player['email'] }}" disabled>
                    </div>
                    <div class="form-group">
                        <label>Tel&eacute;fono</label>
                        <input type="text" value="{{ $player['telephone'] }}" disabled>
                    </div>
                    <div class="form-group">
                        <label>Sexo</label>
                        <input type="text" value="{{ $player['sex'] }}" disabled>
                    </div>
                    <div class="form-group full">
                        <label>Nombre de usuario</label>
                        <input type="text" name="username" value="{{ old('username', $player['username']) }}" disabled required>
                    </div>
                    <div class="form-group full">
                        <label>Nueva contrase&ntilde;a <small style="font-weight:normal">(dejar en blanco para no cambiar)</small></label>
                        <input type="password" name="password" disabled>
                    </div>
                    <div class="form-group full">
                        <label>Confirmar contrase&ntilde;a</label>
                        <input type="password" name="password_confirmation" disabled>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn-edit-toggle" id="btnEditar" onclick="activarEdicion()">&#9998; Modificar informaci&oacute;n</button>
                    <button type="submit" class="btn-save" id="btnGuardar">Guardar cambios</button>
                    <button type="button" class="btn-cancel" id="btnCancelar" onclick="cancelarEdicion()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Panel: Historial --}}
    <div class="tab-panel" id="tab-historial">
        <div class="card">
            @if(isset($partidas) && count($partidas) > 0)
                <table class="historial-table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Resultado</th>
                            <th>Fichas ganadas/perdidas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($partidas as $partida)
                        <tr>
                            <td>{{ $partida->created_at->format('d/m/Y') }}</td>
                            <td>{{ $partida->resultado }}</td>
                            <td>{{ $partida->fichas }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="historial-empty">
                    &#127183; Todav&iacute;a no has jugado ninguna partida.
                </div>
            @endif
        </div>
    </div>

</div>

<script>
function switchTab(name, btn) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
}

function activarEdicion() {
    document.querySelectorAll('#perfilForm input:not([type=file])').forEach(i => i.disabled = false);
    document.getElementById('input-foto').disabled = false;
    document.getElementById('btnEditar').style.display = 'none';
    document.getElementById('btnGuardar').style.display = 'inline-block';
    document.getElementById('btnCancelar').style.display = 'inline-block';
}

function cancelarEdicion() {
    document.querySelectorAll('#perfilForm input').forEach(i => i.disabled = true);
    document.getElementById('btnEditar').style.display = 'inline-block';
    document.getElementById('btnGuardar').style.display = 'none';
    document.getElementById('btnCancelar').style.display = 'none';
}

// Si hay errores de validación, abrir directamente la pestaña de datos
@if($errors->any() || session('success'))
    switchTab('datos', document.querySelectorAll('.tab-btn')[1]);
    @if($errors->any())
        activarEdicion();
    @endif
@endif
</script>

@endsection
