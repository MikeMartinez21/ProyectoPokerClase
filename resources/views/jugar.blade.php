@extends('home')

@section('content')

    <div class="jugar-container">
        <img src="{{ secure_asset('images/Imagenes_Adorno/Star.png') }}" class="adorno-lateral" alt="Adorno">
        <div class="jugar-wrap">
        <h1>¿Qué quieres hacer?</h1>
        <p>Crea una partida nueva o únete a una existente con tus amigos.</p>
        <div class="jugar-btns">
            <button onclick="abrirPopupCrear()" class="btn">🃏 Crear Partida</button>
            <button onclick="abrirPopupUnirse()" class="btn">🎮 Unirse a Partida</button>
        </div>
        </div>
        <img src="{{ secure_asset('images/Imagenes_Adorno/Star.png') }}" class="adorno-lateral" alt="Adorno">
    </div>

    <div id="popup_crear"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000;">
        <div
            style="background: white; width: 90%; max-width: 400px; margin: 80px auto; padding: 20px; border-radius: 10px; text-align: center;">

            <h3>Configurar Nueva Partida</h3>
            <hr><br>

            <label>Jugadores (2-9):</label>
            <input type="number" id="input_max_players" value="6" min="2" max="9"
                style="width: 100%; margin-bottom: 15px;"><br>

            <label>Ciega Pequeña:</label>
            <input type="number" id="input_small_blind" value="10" style="width:100%;margin-bottom:15px;"><br>

            <label>Ciega grande:</label>
            <input type="number" id="input_big_blind" value="20" style="width:100%;margin-bottom:15px;"><br>

            <label>Fichas iniciales (Buy-in)</label>
            <input type="number" id="input_buy_in" value="1000" style="width:100%;margin-bottom: 20px;"><br>

            <button onclick="crearPartida()" class="btn" style="background: green; color:white;">Confirmar y Crear</button>
            <button onclick="cerrarPopupCrear()" class="btn" style="background: red; color: white;">Cancelar</button>
        </div>
    </div>

    <div id="popup_unirse" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000;">
    <div style="background: white; width: 90%; max-width: 400px; margin: 80px auto; padding: 20px; border-radius: 10px; text-align: center;">

    <h3>Unirse a una Partida</h3>
    <hr><br>

    <label>Codigo de la mesa:</label>
    <input type="text" id="input_codigo_unirse" placeholder="Ej: XY633" style="width:100%;margin-bottom:15px;text-transform: uppercase;"><br>

    <label>Fichas para jugar (Buy-in)</label>
    <input type="number" id="input_buy_in_unirse" value="1000" style="width:100%; margin-bottom:20px;"><br>

    <button onclick="unirsePartida()" class="btn" style="background:blue;color:white;">Entrar a la Mesa</button>
    <button onclick="cerrarPopupCrear()" class="btn" style="background: red; color: white;">Cancelar</button>

@endsection
@push('scripts')
    <script src="{{ secure_asset('js/lobby.js') }}?v={{ time() }}"></script>
@endpush