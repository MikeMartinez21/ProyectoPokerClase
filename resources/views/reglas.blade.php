@extends('home')

@section('content')

<div class="reglas-wrap">
    <h1>¿Cómo jugar?</h1>
    <p>En esta sección encontrarás las reglas básicas para jugar al poker. El objetivo del juego es formar la mejor mano de cinco cartas posible utilizando tus cartas privadas y las cartas comunitarias en la mesa.</p>

    <div class="reglas-content">
        <div class="reglas-lista">
            <h2>Valor de las manos</h2>
            <ul>
                <li><strong>Escalera Real:</strong> A, K, Q, J, 10 del mismo palo.</li>
                <li><strong>Escalera de Color:</strong> Cinco cartas consecutivas del mismo palo.</li>
                <li><strong>Póker:</strong> Cuatro cartas del mismo valor.</li>
                <li><strong>Full House:</strong> Tres cartas del mismo valor y dos cartas de otro valor.</li>
                <li><strong>Color:</strong> Cinco cartas del mismo palo, sin importar el orden.</li>
                <li><strong>Escalera:</strong> Cinco cartas consecutivas de diferentes palos.</li>
                <li><strong>Trío:</strong> Tres cartas del mismo valor.</li>
                <li><strong>Doble Pareja:</strong> Dos pares de cartas del mismo valor.</li>
                <li><strong>Pareja:</strong> Dos cartas del mismo valor.</li>
                <li><strong>Carta Alta:</strong> Si no tienes ninguna de las manos anteriores, tu mano se valora por la carta más alta que tengas.</li>
            </ul>
        </div>

        <div class="reglas-imagen">
            <img src="{{ secure_asset('images/Combinaciones/1.png') }}" alt="Combinaciones de poker">
        </div>
    </div>

    <p class="reglas-footer">Asegúrate de entender bien estas combinaciones para poder jugar con éxito. ¡Buena suerte!</p>
</div>

@endsection
