<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PokerTable;
use App\Models\Seat;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function show($code)
    {
        $mesa = \App\Models\PokerTable::where('code', $code)->firstOrFail()->fresh();
        $miid = \Illuminate\Support\Facades\Auth::id();
        $jugadorActual = \Illuminate\Support\Facades\Auth::user();
        $asientos = $mesa->seats()->with('player')->get();

        $miAsiento = $asientos->where('player_id', $miid)->first();

        if(!$miAsiento){
            $asientosLibre = $asientos->whereNull('player_id')->first();

            if($asientosLibre){
                $costeEntrada = 1000;

                if($jugadorActual->chips < $costeEntrada){
                    return redirect()->back()->with('error', 'No tienes suficientes fichas para entrar a la mesa.');
                }

                $jugadorActual->chips -= $costeEntrada;
                $jugadorActual->save();

                $asientosLibre->player_id = $miid;
                $asientosLibre->session_stack = $costeEntrada;
                $asientosLibre->save();

                $asientos = $mesa->seats()->with('player')->get();
            } else{
                return redirect('/inicio')->with('error', 'La mesa está llena. No puedes unirte.');
            }
        }

        $codigo = $mesa->code;

        return view('partida', compact(
            'mesa',
            'jugadorActual',
            'codigo',
            'asientos'
        ) + ['miId' => $miid]);
    }

    public function empezarPartida($codigo)
    {
        $mesa = \App\Models\PokerTable::where('code', $codigo)->first();

        $asientosOcupados = $mesa->seats()->whereNotNull('player_id')->where('is_away', false)->get();
        foreach ($asientosOcupados as $asiento) {
            if ($asiento->session_stack < $mesa->big_blind) {
                return redirect()->back()->with('error', 'No se puede empezar: Hay jugadores sin fichas suficientes.');
            }
        }

        if ($mesa && $mesa->creator_id == \Illuminate\Support\Facades\Auth::id()) {

            \App\Models\GameLog::where('poker_table_id', $mesa->id)->delete();

            \App\Models\GameLog::create([
                'poker_table_id' => $mesa->id,
                'message' => '🃏 ═══ NUEVA MANO ═══'
            ]);

            $palos = ['hearts','diamonds','clubs','spades'];
            $valores = ['A','02','03','04','05','06','07','08','09','10','J','Q','K'];
            $baraja = [];

            foreach ($palos as $palo){
                foreach ($valores as $valor){
                    $baraja[] = "card_{$palo}_{$valor}";
                }
            }

            shuffle($baraja);

            $asientos = \App\Models\Seat::where('poker_table_id', $mesa->id)->whereNotNull('player_id')->where('is_away', false)->get();

            foreach ($asientos as $asiento){
                $asiento->card_1 = array_pop($baraja);
                $asiento->card_2 = array_pop($baraja);
                $asiento->is_folded = false;
                $asiento->current_bet = 0;
                $asiento->has_acted = false;
                $asiento->save();
            }

            $asientosOcupados = $mesa->seats()->whereNotNull('player_id')->where('is_away', false)->orderBy('position','asc')->get()->values();
            $numJugadores = $asientosOcupados->count();

            if($numJugadores >= 2){
                // CORREGIDO: Cast estricto a entero (int) para solucionar fallos de tipos en la BD de Railway
                $dealerIndex = $asientosOcupados->search(function($asiento) use ($mesa){
                    return (int)$asiento->player_id == (int)$mesa->dealer_id;
                });

                if($dealerIndex === false){
                    $dealerIndex = 0;
                    $mesa->dealer_id = $asientosOcupados[$dealerIndex]->player_id;
                }

                if($numJugadores == 2){
                    $sbIndex = $dealerIndex;
                    $bbIndex = ($dealerIndex + 1) % $numJugadores;
                    $turnIndex = $dealerIndex; 
                } else {
                    $sbIndex = ($dealerIndex + 1) % $numJugadores;
                    $bbIndex = ($dealerIndex + 2) % $numJugadores;
                    $turnIndex = ($dealerIndex + 3) % $numJugadores;
                }

                $jugadorSB = $asientosOcupados[$sbIndex];
                $jugadorBB = $asientosOcupados[$bbIndex];

                // CORREGIDO: Controlamos que la resta de fichas se guarde bien usando la función max()
                $jugadorSB->session_stack = max(0, $jugadorSB->session_stack - $mesa->small_blind);
                $jugadorSB->current_bet = $mesa->small_blind;
                $jugadorSB->save();

                $jugadorBB->session_stack = max(0, $jugadorBB->session_stack - $mesa->big_blind);
                $jugadorBB->current_bet = $mesa->big_blind;
                $jugadorBB->save();
                
                $mesa->pot = $mesa->small_blind + $mesa->big_blind;
                $mesa->highest_bet = $mesa->big_blind;
                $mesa->turn_speaker = $asientosOcupados[$turnIndex]->player_id;

            } elseif ($numJugadores == 1){
                $mesa->dealer_id = $asientosOcupados[0]->player_id;
                $mesa->turn_speaker = $asientosOcupados[0]->player_id;
            }

            $mesa->flop_1 = array_pop($baraja);
            $mesa->flop_2 = array_pop($baraja);
            $mesa->flop_3 = array_pop($baraja);
            $mesa->turn = array_pop($baraja);
            $mesa->river = array_pop($baraja);

            $mesa->status = 'playing';
            $mesa->current_round = 'preflop';
            $mesa->save();
        }

        return redirect()->back();
    }

    public function avanzarRonda($codigo)
    {
        $mesa = \App\Models\PokerTable::where('code', $codigo)->first();

        if ($mesa && $mesa->creator_id == \Illuminate\Support\Facades\Auth::id()) {
            if (empty($mesa->current_round) || $mesa->current_round === 'preflop') {
                $mesa->current_round = 'flop';
            } elseif ($mesa->current_round === 'flop') {
                $mesa->current_round = 'turn';
            } elseif ($mesa->current_round === 'turn') {
                $mesa->current_round = 'river';
            }
            
            $mesa->save();
        }

        return redirect()->back();
    }

    public function estadoMesa($codigo)
    {
        $mesa = \App\Models\PokerTable::where('code', $codigo)->with('seats.player')->first();

        return response()->json([
            'status' => 'ok',
            'fase_partida' => $mesa->status, 
            'ronda_actual' => $mesa->current_round, 
            'numero_jugadores' => $mesa->seats->count(), 
            'cartas_comunitarias' => $mesa->comunity_cards, 
        ]);
    }

    public function verificarEstado($codigo)
    {
        $mesa = \App\Models\PokerTable::where('code', $codigo)->first();

        if (!$mesa) {
            return response()->json(['error' => 'Mesa no encontrada'], 404);
        }

        return response()->json([
            'estado' => $mesa->status, 
            'ronda' => $mesa->current_round
        ]);
    }

    public function pasarTurno($codigo)
    {
        $mesa = \App\Models\PokerTable::where('code', $codigo)->firstOrFail();

        if ($mesa->turn_speaker != auth()->id()) {
            return redirect()->back();
        }

        $asientoActual = $mesa->seats()->where('player_id', auth()->id())->firstOrFail();

        $diferencia = $mesa->highest_bet - $asientoActual->current_bet;

        if ($diferencia > 0) {
            if ($asientoActual->session_stack < $diferencia) {
                // All-in: pone todo lo que tiene
                $mesa->pot += $asientoActual->session_stack;
                $asientoActual->current_bet += $asientoActual->session_stack;
                $asientoActual->session_stack = 0;
            } else {
                $asientoActual->session_stack -= $diferencia;
                $asientoActual->current_bet += $diferencia;
                $mesa->pot += $diferencia;
            }
            $mesa->save();
        }

        $asientoActual->has_acted = true;
        $asientoActual->save();

        $rondaTerminada = $this->verificarFinDeRonda($mesa);

        if (!$rondaTerminada) {
            $this->avanzarTurno($mesa, $asientoActual);
        }

        \App\Models\GameLog::create([
            'poker_table_id' => $mesa->id,
            'message' => '👉 ' . auth()->user()->name . ' ha pasado.'
        ]);

        return redirect()->back();
    }

    public function apostarFichas(\Illuminate\Http\Request $request, $codigo){

        $mesa = \App\Models\PokerTable::where('code', $codigo)->firstOrFail();

        if($mesa->turn_speaker != auth()->id()){
            return redirect()->back();
        }

        $asientoActual = $mesa->seats()->where('player_id', auth()->id())->firstOrFail();

        $nuevaApuesta = (int) $request->input('cantidad');

        if($nuevaApuesta <= $mesa->highest_bet){
            return redirect()->back()->with('error', 'Debes apostar más que la apuesta actual.');
        }

        $costeReal = $nuevaApuesta - $asientoActual->current_bet;

        if($asientoActual->session_stack < $costeReal){
            return redirect()->back()->with('error', 'No tienes suficientes fichas para esa apuesta.');
        }

        $asientoActual->session_stack -= $costeReal;
        $asientoActual->current_bet = $nuevaApuesta;
        $asientoActual->has_acted = true;
        $asientoActual->save();

        $mesa->pot += $costeReal;
        $mesa->highest_bet = $nuevaApuesta;
        $mesa->save();

        // Resetear has_acted de los demás para que tengan que responder a la subida
        $mesa->seats()
            ->whereNotNull('player_id')
            ->where('is_folded', false)
            ->where('player_id', '!=', auth()->id())
            ->where('session_stack', '>', 0)
            ->update(['has_acted' => false]);

        $this->avanzarTurno($mesa, $asientoActual);

        \App\Models\GameLog::create([
        'poker_table_id' => $mesa->id,
        'message' => '💰 ' . auth()->user()->name . ' ha apostado ' . $request->input('cantidad') . ' fichas.'
        ]);

        // Verificar fin de ronda por si todos ya actuaron
        $this->verificarFinDeRonda($mesa);

        return redirect()->back();
    }

    public function estadoPartida($codigo){
        $mesa = \App\Models\PokerTable::where('code', $codigo)->first();

        if(!$mesa){
            return response()->json(['error' => 'Mesa no encontrada'], 404);
        }

        $alguienSinFichas = $mesa->seats()->whereNotNull('player_id')->where('session_stack', '<', $mesa->big_blind)->count() > 0;

        return response()->json([
            'status' => $mesa->status,
            'current_round' => $mesa->current_round,
            'seats_count' => $mesa->seats->count(),
            'turn_speaker' => $mesa->turn_speaker,
            'alguien_sin_fichas' => $alguienSinFichas
        ]);
    }

    public function retirarse($codigo){
        $mesa =\App\Models\PokerTable::where('code',$codigo)->firstOrFail();

        if($mesa->turn_speaker != auth()->id()){
            return redirect()->back();
        }

        $asientoActual = $mesa->seats()->where('player_id', auth()->id())->firstOrFail();
        $asientoActual->is_folded = true;
        $asientoActual->save();

        $asientosVivos = $mesa->seats()
            ->whereNotNull('player_id')
            ->where('is_folded', false)
            ->orderBy('position','asc')
            ->get();

        if($asientosVivos->count() == 1){
            $ganador = $asientosVivos->first();
            $ganador->session_stack += $mesa->pot;
            $ganador->save();

            $nombreGanador = $ganador->player ? $ganador->player->name : 'Un jugador';

            $mesa->pot = 0;
            $mesa->current_round = 'finished';
            $mesa->turn_speaker = null;
            $mesa->winner_message = '🏆 ' . $nombreGanador . ' gana por retiro de los demás';
            $mesa->save();

            \App\Models\GameLog::create([
                'poker_table_id' => $mesa->id,
                'message' => '🏆 ' . $nombreGanador . ' gana el bote por retiro.'
            ]);

            return redirect()->back();
        }

        $siguienteAsiento = $asientosVivos->where('position', '>', $asientoActual->position)->first();

        if(!$siguienteAsiento){
            $siguienteAsiento = $asientosVivos->first();
        }

        $mesa->turn_speaker = $siguienteAsiento->player_id;
        $mesa->save();

        // Verificar si la ronda termina tras el fold
        $this->verificarFinDeRonda($mesa);

        \App\Models\GameLog::create([
        'poker_table_id' => $mesa->id,
        'message' => '❌ ' . auth()->user()->name . ' se ha retirado.'
        ]);

        return redirect()->back();
    }

    /**
     * Avanza el turno al siguiente jugador que pueda actuar (no folded, con fichas)
     */
    private function avanzarTurno($mesa, $asientoActual)
    {
        $asientosVivos = $mesa->seats()
            ->whereNotNull('player_id')
            ->where('is_folded', false)
            ->where('session_stack', '>', 0)
            ->orderBy('position', 'asc')
            ->get();

        // Si no hay nadie con fichas que pueda actuar, la ronda debe terminar
        if ($asientosVivos->isEmpty()) {
            $this->verificarFinDeRonda($mesa);
            return;
        }

        $siguienteAsiento = $asientosVivos->where('position', '>', $asientoActual->position)->first();

        if (!$siguienteAsiento) {
            $siguienteAsiento = $asientosVivos->first();
        }

        $mesa->turn_speaker = $siguienteAsiento->player_id;
        $mesa->save();
    }

    public function verificarFinDeRonda($mesa)
    {
        $asientosVivos = $mesa->seats()->whereNotNull('player_id')->where('is_folded', false)->get();

        // Primero verificar si los jugadores con fichas aún necesitan actuar
        $rondaDebeContinuar = false;
        foreach ($asientosVivos as $asiento) {
            // Jugadores sin fichas (all-in) no necesitan actuar
            if ($asiento->session_stack == 0) continue;
            if ($asiento->current_bet < $mesa->highest_bet || !$asiento->has_acted) {
                $rondaDebeContinuar = true;
                break; 
            }
        }

        if ($rondaDebeContinuar) {
            return false;
        }

        // Todos los que pueden actuar ya actuaron. Ahora verificar si hay que ir directo al showdown
        $jugadoresConFichas = $asientosVivos->where('session_stack', '>', 0);
        if ($jugadoresConFichas->count() <= 1 && $asientosVivos->count() >= 2) {
            // Todos all-in (o solo 1 con fichas): ir directo al showdown
            foreach ($asientosVivos as $asiento) {
                $asiento->current_bet = 0;
                $asiento->has_acted = false;
                $asiento->save();
            }
            $mesa->highest_bet = 0;
            $this->resolverShowdown($mesa);
            return true;
        }

        foreach ($asientosVivos as $asiento) {
            $asiento->current_bet = 0;
            $asiento->has_acted = false; 
            $asiento->save();
        }
        $mesa->highest_bet = 0;

        // CORREGIDO: Añadido return true directo tras invocar el Showdown para romper el flujo en seco y evitar el bucle infinito
        switch ($mesa->current_round) {
            case 'preflop':
                $mesa->current_round = 'flop';
                break; 
            case 'flop':
                $mesa->current_round = 'turn';
                break;
            case 'turn':
                $mesa->current_round = 'river';
                break;
            case 'river':
                $mesa->current_round = 'showdown';
                $this->resolverShowdown($mesa);
                return true; 
        }

        if ($mesa->current_round != 'showdown' && $mesa->current_round != 'finished') {
            $asientosOcupados = $mesa->seats()->whereNotNull('player_id')->orderBy('position', 'asc')->get()->values();
            $dealerIndex = $asientosOcupados->search(function($a) use ($mesa){
                return $a->player_id == $mesa->dealer_id;
            });
            
            $numJugadores = $asientosOcupados->count();
            $siguienteTurno = null;
            
            for ($i = 1; $i <= $numJugadores; $i++) {
                $checkIndex = ($dealerIndex + $i) % $numJugadores;
                $candidato = $asientosOcupados[$checkIndex];
                
                if (!$candidato->is_folded) {
                    $siguienteTurno = $candidato->player_id;
                    break;
                }
            }
            $mesa->turn_speaker = $siguienteTurno;
        } else {
            $mesa->turn_speaker = null; 
        }

        $mesa->save();

        \App\Models\GameLog::create([
        'poker_table_id' => $mesa->id,
        'message' => '🎴 ═══ ' . strtoupper($mesa->current_round) . ' ═══'
        ]);

        return true; 
    }

    public function resolverShowdown($mesa)
    {
        $asientosVivos = $mesa->seats()->whereNotNull('player_id')->where('is_folded', false)->get();
        $comunes = [$mesa->flop_1, $mesa->flop_2, $mesa->flop_3, $mesa->turn, $mesa->river];

        $mejorPuntuacion = 0; 
        $ganadores = [];

        foreach ($asientosVivos as $asiento) {
            $cartasJugador = [$asiento->card_1, $asiento->card_2];
            $manoCompleta = array_merge($cartasJugador, $comunes);
            $puntuacion = $this->evaluarMano($manoCompleta);

            if ($puntuacion > $mejorPuntuacion) {
                $mejorPuntuacion = $puntuacion;
                $ganadores = [$asiento]; 
            } elseif ($puntuacion == $mejorPuntuacion) {
                $ganadores[] = $asiento; 
            }
        }

        $nombreJugada = 'Carta Alta';
        if ($mejorPuntuacion >= 10000) $nombreJugada = 'Escalera Real';
        elseif ($mejorPuntuacion >= 9000) $nombreJugada = 'Escalera de Color';
        elseif ($mejorPuntuacion >= 8000) $nombreJugada = 'Póker';
        elseif ($mejorPuntuacion >= 7000) $nombreJugada = 'Full House';
        elseif ($mejorPuntuacion >= 6000) $nombreJugada = 'Color';
        elseif ($mejorPuntuacion >= 5000) $nombreJugada = 'Escalera';
        elseif ($mejorPuntuacion >= 4000) $nombreJugada = 'Trío';
        elseif ($mejorPuntuacion >= 3000) $nombreJugada = 'Doble Pareja';
        elseif ($mejorPuntuacion >= 2000) $nombreJugada = 'Pareja';

        $nombresGanadores = [];
        foreach ($ganadores as $ganador) {
            $nombresGanadores[] = $ganador->player ? $ganador->player->name : 'Un jugador';
        }
        
        $textoFinal = implode(' y ', $nombresGanadores) . " gana con " . $nombreJugada;

        $premioPorGanador = floor($mesa->pot / count($ganadores));
        foreach ($ganadores as $ganador) {
            $ganador->session_stack += $premioPorGanador;
            $ganador->save();
        }

        $mesa->pot = 0;
        $mesa->highest_bet = 0;
        $mesa->current_round = 'finished'; 
        $mesa->turn_speaker = null;
        $mesa->winner_message = $textoFinal; 
        $mesa->save();
    }

    public function evaluarMano($cartas) 
    {
        $numeros = [];
        $palos = [];
        
        foreach ($cartas as $carta) {
            if (!$carta) continue; 
            
            $partes = explode('_', $carta);
            if (count($partes) < 3) continue; 
            
            $palo = $partes[1]; 
            $valorStr = $partes[2]; 
            
            if ($valorStr === 'A') $n = 14;
            elseif ($valorStr === 'K') $n = 13;
            elseif ($valorStr === 'Q') $n = 12;
            elseif ($valorStr === 'J') $n = 11;
            elseif ($valorStr === '10') $n = 10;
            else $n = (int)$valorStr; 
            
            $numeros[] = $n;
            $palos[] = $palo;
        }

        if (empty($numeros)) return 0;
        
        $conteoNumeros = array_count_values($numeros);
        arsort($conteoNumeros);
        $maxReps = max($conteoNumeros);
        
        $conteoPalos = array_count_values($palos);
        $esColor = max($conteoPalos) >= 5;
        
        // Detectar escalera (5 cartas consecutivas)
        $uniqueNums = array_unique($numeros);
        rsort($uniqueNums);
        // Añadir As como 1 para escalera baja (A-2-3-4-5)
        if (in_array(14, $uniqueNums)) {
            $uniqueNums[] = 1;
        }
        
        $esEscalera = false;
        $topEscalera = 0;
        for ($i = 0; $i <= count($uniqueNums) - 5; $i++) {
            if ($uniqueNums[$i] - $uniqueNums[$i+4] == 4) {
                // Verificar que son consecutivas
                $consecutivas = true;
                for ($j = $i; $j < $i + 4; $j++) {
                    if ($uniqueNums[$j] - $uniqueNums[$j+1] != 1) {
                        $consecutivas = false;
                        break;
                    }
                }
                if ($consecutivas) {
                    $esEscalera = true;
                    $topEscalera = $uniqueNums[$i];
                    break;
                }
            }
        }

        // Detectar escalera de color
        $esEscaleraColor = false;
        $topEscaleraColor = 0;
        if ($esColor) {
            // Encontrar el palo del color
            $paloColor = array_search(max($conteoPalos), $conteoPalos);
            $numsDelColor = [];
            for ($i = 0; $i < count($numeros); $i++) {
                if ($palos[$i] === $paloColor) {
                    $numsDelColor[] = $numeros[$i];
                }
            }
            $uniqueColor = array_unique($numsDelColor);
            rsort($uniqueColor);
            if (in_array(14, $uniqueColor)) {
                $uniqueColor[] = 1;
            }
            for ($i = 0; $i <= count($uniqueColor) - 5; $i++) {
                if ($uniqueColor[$i] - $uniqueColor[$i+4] == 4) {
                    $consecutivas = true;
                    for ($j = $i; $j < $i + 4; $j++) {
                        if ($uniqueColor[$j] - $uniqueColor[$j+1] != 1) {
                            $consecutivas = false;
                            break;
                        }
                    }
                    if ($consecutivas) {
                        $esEscaleraColor = true;
                        $topEscaleraColor = $uniqueColor[$i];
                        break;
                    }
                }
            }
        }

        $cartaAlta = max($numeros);
        $parejaAlta = array_key_first($conteoNumeros);
        
        // Jerarquía: Escalera Real/Color > Póker > Full > Color > Escalera > Trío > Doble Pareja > Pareja > Carta Alta
        if ($esEscaleraColor && $topEscaleraColor == 14) return 10000 + 14; // Escalera Real
        if ($esEscaleraColor) return 9000 + $topEscaleraColor; // Escalera de Color
        if ($maxReps == 4) return 8000 + $parejaAlta; // Póker
        if ($maxReps == 3 && count($conteoNumeros) >= 2 && array_values($conteoNumeros)[1] >= 2) return 7000 + $parejaAlta; // Full House
        if ($esColor) return 6000 + $cartaAlta; // Color
        if ($esEscalera) return 5000 + $topEscalera; // Escalera
        if ($maxReps == 3) return 4000 + $parejaAlta; // Trío
        if ($maxReps == 2 && count(array_filter($conteoNumeros, fn($v) => $v >= 2)) >= 2) return 3000 + $parejaAlta; // Doble Pareja
        if ($maxReps == 2) return 2000 + $parejaAlta; // Pareja
        return 1000 + $cartaAlta; // Carta Alta
    }

    public function siguienteMano($codigo)
    {
        $mesa = \App\Models\PokerTable::where('code', $codigo)->firstOrFail();

        if ($mesa->creator_id != auth()->id()) {
            return redirect()->back();
        }

        // Evitar bucle: solo procesar si la partida realmente terminó
        if ($mesa->current_round !== 'finished') {
            return redirect()->back();
        }

        $asientosOcupados = $mesa->seats()->whereNotNull('player_id')->where('is_away', false)->orderBy('position', 'asc')->get()->values();
        $numJugadores = $asientosOcupados->count();

        // Verificar que todos tienen fichas suficientes
        $alguienSinFichas = $asientosOcupados->contains(function($a) use ($mesa) {
            return $a->session_stack < $mesa->big_blind;
        });

        if ($alguienSinFichas) {
            return redirect()->back();
        }

        if ($numJugadores >= 2) {
            $dealerIndex = $asientosOcupados->search(function($asiento) use ($mesa){
                return (int)$asiento->player_id == (int)$mesa->dealer_id;
            });

            if ($dealerIndex === false) $dealerIndex = 0;

            $nuevoDealerIndex = ($dealerIndex + 1) % $numJugadores;
            $mesa->dealer_id = $asientosOcupados[$nuevoDealerIndex]->player_id;
            $mesa->status = 'waiting';
            $mesa->current_round = 'waiting';
            $mesa->winner_message = null;
            $mesa->save();
            
            return $this->empezarPartida($codigo);
        }

        return redirect()->back();
    }

    public function recargarFichas(\Illuminate\Http\Request $request, $codigo)
    {
        $mesa = \App\Models\PokerTable::where('code', $codigo)->firstOrFail();
        $asiento = $mesa->seats()->where('player_id', auth()->id())->firstOrFail();

        $cantidad = (int) $request->input('cantidad');

        if ($cantidad < ($mesa->big_blind * 10)) {
            return redirect()->back()->with('error', 'Debes recargar más fichas.');
        }

        $asiento->session_stack += $cantidad;
        $asiento->save();

        \App\Models\GameLog::create([
            'poker_table_id' => $mesa->id,
            'message' => '💰 ' . auth()->user()->name . ' ha hecho recompra de ' . $cantidad . ' fichas.'
        ]);

        return redirect()->back();
    }

    public function salirPartida($codigo)
    {
        $mesa = \App\Models\PokerTable::where('code', $codigo)->firstOrFail();
        $user = \Illuminate\Support\Facades\Auth::user();
        $asiento = $mesa->seats()->where('player_id', $user->id)->first();

        if ($asiento) {
            $user->chips += $asiento->session_stack;
            $user->save();

            $asiento->session_stack = 0;
            $asiento->is_folded = true;
            $asiento->current_bet = 0;
            $asiento->has_acted = false;
            $asiento->card_1 = null;
            $asiento->card_2 = null;
            $asiento->is_away = true;
            $asiento->save();

            \App\Models\GameLog::create([
                'poker_table_id' => $mesa->id,
                'message' => '🚶 ' . $user->name . ' ha salido de la mesa.'
            ]);
        }

        return redirect('/inicio')->with('success', 'Has salido de la partida y tus fichas se han guardado.');
    }
}