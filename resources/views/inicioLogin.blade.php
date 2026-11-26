@extends('home')

@section('content')
<script>
let imagenes = [
    "{{ secure_asset('images/Imagenes/1.png') }}",
    "{{ secure_asset('images/Imagenes/2.png') }}",
    "{{ secure_asset('images/Imagenes/3.png') }}"
];
let indice = 0;
function cambiarImagen(dir) {
    indice = (indice + dir + imagenes.length) % imagenes.length;
    document.getElementById('Imagen').src = imagenes[indice];
}
</script>

<div class="inicio-container">
    <img src="{{ secure_asset('images/Imagenes_Adorno/Star.png') }}" class="adorno-lateral" alt="Adorno">
    <div class="inicio-wrap">
    <h1>Bienvenido a Star Platinum Poker</h1>
    <p>¡Disfruta de la mejor experiencia de poker en línea! Aquí podrás jugar, aprender las reglas y competir con otros jugadores. ¡Buena suerte!</p>

    <div class="carrusel">
        <span class="flecha" onclick="cambiarImagen(-1)">⬅</span>
        <img id="Imagen" src="{{ secure_asset('images/Imagenes/1.png') }}" alt="Imagen de poker">
        <span class="flecha" onclick="cambiarImagen(1)">➡</span>
    </div>

    <h2>¿Cómo jugar?</h2>
    <p class="desc">Si quieres saber cómo jugar, haz clic en el botón de REGLAS. Allí encontrarás toda la información que necesitas para convertirte en un experto del poker.</p>
    <a href="/reglas" class="btn">&#128214; Ver Reglas</a>
</div>
    <img src="{{ secure_asset('images/Imagenes_Adorno/Star.png') }}" class="adorno-lateral" alt="Adorno">
</div>

@endsection
