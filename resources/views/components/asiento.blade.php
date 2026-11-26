@props(['asiento', 'miId', 'status', 'dealerId' => null])

<div class="asiento-jugador posicion-{{ $asiento->position }} {{ $asiento->player_id == $miId ? 'mi-asiento' : '' }}" 
     style=" {{ $asiento->is_folded ? 'opacity: 0.4;' : '' }}">
    
    <p class="nombre-jugador">{{ $asiento->player_id == $miId ? 'Tú' : ($asiento->player->username ?? 'Jugador') }}</p>
    <p class="fichas-jugador">{{ $asiento->session_stack }} Fichas</p>

    {{-- Si está retirado mostramos el texto, si no, mostramos las cartas --}}
    @if($asiento->is_folded)
        <div style="color: #e74c3c; font-weight: bold; margin-top: 10px; font-size: 0.9rem;">
            RETIRADO
        </div>
    @elseif($status !== 'waiting')
        <div class="cartas-jugador">
            @if($asiento->player_id == $miId)
                @if($asiento->card_1)
                    <x-carta :nombre="$asiento->card_1" />
                    <x-carta :nombre="$asiento->card_2" />
                @endif
            @else
                <x-carta nombre="card_back" />
                <x-carta nombre="card_back" />
            @endif
        </div>
    @endif

    {{-- Ficha del Dealer --}}
    @if($asiento->player_id && $asiento->player_id == $dealerId)
        <div style="position: absolute; top: -8px; right: -8px; width: 22px; height: 22px; background: white; color: black; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px; border: 2px solid #ccc; box-shadow: 0 2px 5px rgba(0,0,0,0.5); z-index: 10;">
            D
        </div>
    @endif
</div>