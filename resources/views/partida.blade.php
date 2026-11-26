<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mesa {{ $codigo }} - Poker</title>
    <link rel="stylesheet" href="/css/partida.css?v=5">
</head>

@php
    $alguienSinFichas = $asientos->whereNotNull('player_id')->where('is_away', false)->where('session_stack', '<', $mesa->big_blind)->count() > 0;
@endphp

<body data-alguien-sin-fichas="{{ $alguienSinFichas ? 'true' : 'false' }}">
@php
    $miAsiento = $asientos->where('player_id', auth()->id())->first();
    $alguienSinFichas = $asientos->whereNotNull('player_id')->where('is_away', false)->where('session_stack', '<', $mesa->big_blind)->count() > 0;
    
    // NUEVO: Cargamos los últimos 15 mensajes del registro
    $historial = \App\Models\GameLog::where('poker_table_id', $mesa->id)->latest()->take(15)->get();
@endphp
    
    @if($miAsiento && $miAsiento->session_stack < $mesa->big_blind && $mesa->current_round === 'finished')
    <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 99999; display: flex; justify-content: center; align-items: center; backdrop-filter: blur(5px);">
        <div style="background: #1a1a1a; padding: 40px; border-radius: 12px; border: 2px solid #e74c3c; text-align: center; color: white;">
            <h2 style="margin-top: 0; color: #e74c3c; font-size: 2rem;">¡Te has quedado sin fichas!</h2>
            <p style="color: #ccc; font-size: 1.1rem; margin-bottom: 25px;">No tienes suficientes fichas para pagar la próxima ciega.</p>
            
            <form action="/partida/{{ $codigo }}/recargar" method="POST">
                @csrf
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 10px; color: #aaa;">Fichas a comprar:</label>
                    <input type="number" name="cantidad" value="1000" min="{{ $mesa->big_blind * 10 }}" style="padding: 12px; width: 150px; border-radius: 6px; border: 1px solid #444; background: #333; color: white; text-align: center; font-weight: bold; font-size: 1.2rem;">
                </div>
                <button type="submit" style="background: #2ecc71; color: #000; border: none; padding: 14px 28px; font-weight: bold; border-radius: 6px; cursor: pointer; font-size: 1.1rem; width: 100%;">
                    💰 COMPRAR FICHAS
                </button>
            </form>
        </div>
    </div>
    @endif

    @if($miAsiento && $miAsiento->is_folded && $mesa->status === 'playing' && $mesa->current_round !== 'finished')
    <div style="position: fixed; bottom: 30px; left: 50%; transform: translateX(-50%); z-index: 99998; background: rgba(0,0,0,0.8); padding: 15px 30px; border-radius: 10px; border: 1px solid #f39c12; text-align: center;">
        <p style="margin: 0; color: #f39c12; font-weight: bold; font-size: 1.1rem;">⏳ Tienes que esperar a que acabe la ronda para jugar</p>
    </div>
    @endif

    <div class="marcador-superior">
        <h2>Partida: {{ $codigo }}</h2>
        <p style="margin: 5px 0 0 0; color: #aaa;">
            Mesa de {{ $mesa->max_players }} jugadores | Ciegas: {{ $mesa->small_blind }} / {{ $mesa->big_blind }}
        </p>
    </div>
    <div style="position: absolute; top: 15px; right: 20px; z-index: 9999;">
        <div style="position: relative; display: inline-block;" id="menu-dropdown">
            <button onclick="document.getElementById('dropdown-content').style.display = document.getElementById('dropdown-content').style.display === 'block' ? 'none' : 'block'" style="background: #34495e; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 1.1rem; box-shadow: 0 2px 5px rgba(0,0,0,0.5);">
                ⚙️ Opciones ▼
            </button>
            
            <div id="dropdown-content" style="display: none; position: absolute; right: 0; background-color: #2c3e50; min-width: 180px; box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.5); border-radius: 6px; overflow: hidden; margin-top: 5px;">
                <button onclick="document.getElementById('popup-reglas').style.display='flex'; document.getElementById('dropdown-content').style.display='none'" style="width: 100%; text-align: left; background: none; border: none; color: white; padding: 12px 16px; cursor: pointer; font-size: 1rem; border-bottom: 1px solid #1a252f;">
                    📜 Ver Reglas
                </button>
                <form action="/partida/{{ $codigo }}/salir" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" style="width: 100%; text-align: left; background: #e74c3c; border: none; color: white; padding: 12px 16px; cursor: pointer; font-size: 1rem;">
                        🚪 Salir al Home
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div id="popup-reglas" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 100000; justify-content: center; align-items: center; backdrop-filter: blur(5px);">
        <div style="background: #1a1a1a; padding: 30px; border-radius: 12px; border: 2px solid #3498db; color: white; max-width: 600px; text-align: center; box-shadow: 0 10px 30px rgba(52, 152, 219, 0.3);">
            <h2 style="color: #3498db; margin-top: 0; font-size: 1.8rem;">🏆 Manos de Póker</h2>
            <img src="{{ secure_asset('images/Combinaciones/1.png') }}" alt="Combinaciones de poker" style="width: 100%; max-width: 520px; border-radius: 8px; margin: 15px 0; box-shadow: 0 4px 12px rgba(0,0,0,0.5);">
            <button onclick="document.getElementById('popup-reglas').style.display='none'" style="background: #3498db; color: white; border: none; padding: 12px 25px; font-weight: bold; border-radius: 6px; cursor: pointer; font-size: 1.1rem; width: 100%;">
                Entendido
            </button>
        </div>
    </div>

    @if($mesa->current_round === 'finished' && $mesa->winner_message)
        <div style="text-align: center; padding: 10px 0; background: rgba(0,0,0,0.4);">
            <h2 style="color: #f1c40f; text-shadow: 0 4px 6px rgba(0,0,0,0.8); font-size: 1.8rem; margin: 0; letter-spacing: 1px;">
                🏆 {{ $mesa->winner_message }} 🏆
            </h2>
            @if($alguienSinFichas)
                <h3 style="color: #e74c3c; text-shadow: 0 2px 4px rgba(0,0,0,0.8); margin: 5px 0 0 0; font-size: 1.2rem;">
                    Esperando a que los jugadores recarguen fichas... ⏳
                </h3>
            @else
                <h3 style="color: #2ecc71; text-shadow: 0 2px 4px rgba(0,0,0,0.8); margin: 5px 0 0 0; font-size: 1.2rem;">
                    Siguiente mano en <span id="contador">5</span>...
                </h3>
            @endif
        </div>

        @if($mesa->creator_id == $miId && !$alguienSinFichas)
            <form id="form-siguiente-mano" action="/partida/{{ $codigo }}/siguiente-mano" method="POST" style="display: none;">
                @csrf
            </form>
            <script>
                let segundos = 5;
                setInterval(() => {
                    segundos--;
                    if(document.getElementById('contador')) document.getElementById('contador').innerText = segundos;
                }, 1000);
                setTimeout(() => {
                    document.getElementById('form-siguiente-mano').submit();
                }, 5000);
            </script>
        @endif
    @endif

    @if($mesa->status !== 'waiting')
        <div class="turno-indicator" style="position: absolute; top: 100px; left: 50px; z-index: 1000; background: rgba(0,0,0,0.6); padding: 15px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
            @if($mesa->turn_speaker == auth()->id())
                <div style="background:#f39c12;color:#000;padding:8px 16px;border-radius:6px;font-weight:bold;font-size:1.1rem;box-shadow: 0 4px 6px rgba(0,0,0,0.4); border: 2px solid #fff;">
                    ES TU TURNO
                </div>
            @else
                @php $asientoTurno = $asientos->where('player_id', $mesa->turn_speaker)->first(); @endphp
                <div style="color:#fff;font-size:1rem;text-align:center;">
                    Esperando a:<br>
                    <span style="font-weight:bold; color:#3498db; font-size:1.1rem;">{{ $asientoTurno && $asientoTurno->player ? $asientoTurno->player->name : 'Jugador...' }}</span>
                </div>
            @endif
        </div>
    @endif

    <div class="zona-juego" style="display: flex; justify-content: center; align-items: center; min-height: 85vh; position: relative;">
        
        <div class="tapete" style="margin: 0 auto; position: relative;">

            <div style="position: absolute; top: 25px; left: 50%; transform: translateX(-50%); text-align: center; z-index: 20; background: rgba(0,0,0,0.6); padding: 8px 25px; border-radius: 30px; border: 1px solid rgba(255,215,0,0.3); box-shadow: 0 4px 15px rgba(0,0,0,0.4);">
                <div style="font-size: 1.4rem; font-weight: bold; color: #f1c40f; text-shadow: 0 2px 6px rgba(0,0,0,0.9); letter-spacing: 0.5px;">
                    💰 {{ $mesa->pot ?? 0 }} fichas
                </div>
                <div style="color: #00bcd4; font-size: 0.8rem; margin-top: 2px; opacity: 0.9;">
                    Apuesta actual: {{ $mesa->highest_bet }}
                </div>
            </div>

            <div class="centro-mesa" style="display: flex; flex-direction: column; align-items: center;">
                
                @if($mesa->status === 'waiting')
                    @if($alguienSinFichas)
                        <div class="texto-bote" style="color: #e74c3c; font-weight: bold;">⏳ Esperando a que todos compren fichas...</div>
                    @else
                        <div class="texto-bote" style="color: #fff;">Esperando jugadores...</div>
                        @if($mesa->creator_id == $miId)
                            <form action="/partida/{{ $codigo }}/empezar" method="POST">
                                @csrf
                                <button type="submit" class="btn-empezar">EMPEZAR PARTIDA</button>
                            </form>
                        @endif
                    @endif
                @else
                    <div style="display: flex; flex-direction: row; justify-content: center; align-items: center; gap: 10px; width: 100%;">
                        @php
                            $ronda = $mesa->current_round;
                            $showFlop = in_array($ronda, ['flop', 'turn', 'river', 'showdown','finished']);
                            $showTurn = in_array($ronda, ['turn', 'river', 'showdown','finished']);
                            $showRiver = in_array($ronda, ['river', 'showdown','finished']);
                        @endphp
                        <x-carta :nombre="$showFlop ? $mesa->flop_1 : null" />
                        <x-carta :nombre="$showFlop ? $mesa->flop_2 : null" />
                        <x-carta :nombre="$showFlop ? $mesa->flop_3 : null" />
                        <x-carta :nombre="$showTurn ? $mesa->turn : null" />
                        <x-carta :nombre="$showRiver ? $mesa->river : null" />
                    </div>
                @endif
            </div>

            @foreach($asientos as $asiento)
             @if($asiento->player_id)
                <div class="jugador-box position-{{ $asiento->position }}" style="position: absolute; text-align: center; z-index: 10;">
                    <div style="background: rgba(0,0,0,0.8); border: 2px solid #555; border-radius: 8px; padding: 8px 15px; color: white; min-width: 100px; display: flex; align-items: center; gap: 8px; {{ $mesa->turn_speaker == $asiento->player_id ? 'border-color: #f1c40f; box-shadow: 0 0 15px #f1c40f;' : '' }}">
                        @if($asiento->player && $asiento->player->profile_photo)
                            <img src="{{ secure_asset('storage/' . $asiento->player->profile_photo) }}" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; border: 1px solid #555;">
                        @else
                            <div style="width: 30px; height: 30px; border-radius: 50%; background: #444; display: flex; align-items: center; justify-content: center; font-size: 14px;">👤</div>
                        @endif
                        <div>
                            <div style="font-weight: bold; font-size: 1rem;">
                                {{ $asiento->player ? $asiento->player->name : 'Jugador' }}
                            </div>
                            <div style="color: #f1c40f; font-size: 0.85rem;">
                                {{ $asiento->session_stack }} Fichas
                            </div>
                        </div>
                    </div>

                    @if($mesa->status !== 'waiting' && !$asiento->is_folded)
                        <div style="display: flex; justify-content: center; gap: 5px; margin-top: -10px;">
                            @if($asiento->player_id == auth()->id() || $mesa->current_round == 'showdown' || $mesa->current_round == 'finished')
                                <img src="{{ secure_asset('images/cards/' . $asiento->card_1 . '.png') }}" alt="Carta 1" style="width: 70px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                                <img src="{{ secure_asset('images/cards/' . $asiento->card_2 . '.png') }}" alt="Carta 2" style="width: 70px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                            @else
                                <img src="{{ secure_asset('images/cards/card_back.png') }}" alt="Dorso" style="width: 70px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                                <img src="{{ secure_asset('images/cards/card_back.png') }}" alt="Dorso" style="width: 70px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                            @endif
                        </div>
                    @endif
                    
                    @if($mesa->dealer_id == $asiento->player_id)
                        <div style="position: absolute; top: -10px; right: -10px; background: white; color: black; width: 20px; height: 20px; border-radius: 50%; font-weight: bold; font-size: 12px; line-height: 20px; border: 2px solid #333;">D</div>
                    @endif
                </div>
             @endif
            @endforeach
        </div>

        @if($mesa->status === 'playing')
            @php $esMiTurno = ($mesa->turn_speaker == auth()->id()); @endphp
            <div class="panel-derecho" style="position: fixed; right: 50px; top: 50%; transform: translateY(-50%); z-index: 999; display: flex; flex-direction: column; gap: 10px; align-items: center; {{ !$esMiTurno ? 'opacity: 0.3; pointer-events: none;' : '' }}">
                
                @if(!$esMiTurno)
                    <span style="color: #aaa; font-style: italic; font-size: 0.85rem;">Pensando... ⏳</span>
                @endif

                <form action="/partida/{{ $codigo }}/pasar" method="POST" style="margin: 0; width: 100%;">
                    @csrf
                    @php
                        $miApuesta = $miAsiento ? $miAsiento->current_bet : 0;
                        $diferencia = $mesa->highest_bet - $miApuesta;
                    @endphp
                    @if($diferencia > 0)
                        <button type="submit" {{ !$esMiTurno ? 'disabled' : '' }} style="background: #f39c12; color: white; padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%;">IGUALAR ({{ $diferencia }})</button>
                    @else
                        <button type="submit" {{ !$esMiTurno ? 'disabled' : '' }} style="background: #2ecc71; color: white; padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%;">PASAR</button>
                    @endif
                </form>

                <form action="/partida/{{ $codigo }}/apostar" method="POST" style="margin: 0; display: flex; gap: 6px; align-items: center; width: 100%;">
                    @csrf
                    <input type="number" name="cantidad" value="{{ max($mesa->highest_bet, $mesa->big_blind) }}" min="{{ max($mesa->highest_bet, $mesa->big_blind) }}" {{ !$esMiTurno ? 'disabled' : '' }} style="width: 60px; padding: 8px; border-radius: 6px; border: 1px solid #444; background: #222; color: #fff; text-align: center;">
                    <button type="submit" {{ !$esMiTurno ? 'disabled' : '' }} style="background: #3498db; color: white; padding: 12px 16px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold;">APOSTAR</button>
                </form>

                <form action="/partida/{{ $codigo }}/retirarse" method="POST" style="margin: 0; width: 100%;">
                    @csrf
                    <button type="submit" {{ !$esMiTurno ? 'disabled' : '' }} style="background: #e74c3c; color: white; padding: 12px 20px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%;">FOLD</button>
                </form>
            </div>
        @endif
    </div>

    <div class="historial-panel" style="position: fixed; left: 50px; bottom: 30px; width: 320px; height: 220px; background: rgba(0,0,0,0.7); border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; display: flex; flex-direction: column; z-index: 999; box-shadow: 0 10px 25px rgba(0,0,0,0.5); overflow: hidden;">
        
        <div style="background: rgba(0,0,0,0.6); padding: 10px 15px; border-bottom: 1px solid rgba(255,255,255,0.1); color: #00bcd4; font-weight: bold; font-size: 0.95rem; display: flex; align-items: center; gap: 8px;">
            📜 Historial de la Mano
        </div>
        
        <div style="flex-grow: 1; padding: 10px 15px; overflow-y: auto; display: flex; flex-direction: column-reverse; gap: 6px;">
            @forelse($historial as $log)
                <div style="color: #ddd; font-size: 0.85rem; border-bottom: 1px solid rgba(255,255,255,0.05); padding-bottom: 4px;">
                    <span style="color: #777; font-size: 0.75rem;">[{{ $log->created_at->format('H:i') }}]</span> 
                    {{ $log->message }}
                </div>
            @empty
                <div style="color: #777; font-style: italic; text-align: center; margin-top: 20px;">
                    Esperando acciones...
                </div>
            @endforelse
        </div>
    </div>
    @if(session('error') || $errors->any())
    <div style="background: #e74c3c; color: white; text-align: center; padding: 12px; font-weight: bold; border-bottom: 3px solid #c0392b; z-index: 9999; position: relative;">
        {{ session('error') ?? $errors->first() }}
    </div>
    @endif

    <script src="{{ secure_asset('js/game-engine.js') }}"></script>
    <script>
    iniciarVigilante(
        "{{ $mesa->code }}",
        "{{ $mesa->status }}",
        "{{ $mesa->current_round }}",
        {{ $mesa->seats->count() }},
        "{{ $mesa->turn_speaker ?? 'null'}}"
    );
    </script>
</body>
</html>