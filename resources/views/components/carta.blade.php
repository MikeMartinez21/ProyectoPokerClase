@props(['nombre', 'clase' => ''])

@if($nombre)
    <div class="hueco-carta {{ $clase }}">
        <img src="{{ secure_asset('images/cards/' . $nombre . '.png') }}" class="carta-img" alt="Carta {{ $nombre }}">
    </div>
@else
    <div class="hueco-carta {{ $clase }}"></div>
@endif