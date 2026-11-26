<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PokerTable;
use App\Models\Seat;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class LobbyController extends Controller
{
    public function crearPartida(Request $request)
    {
        set_time_limit(120);

        try {
            // Forzar lectura del JSON del body siempre
            $datos = json_decode($request->getContent(), true);
            if (is_array($datos)) {
                $request->merge($datos);
            }

            $request->validate([
                'max_players' => 'required|integer|min:2|max:9',
                'small_blind' => 'required|integer|min:1',
                'big_blind' => ['required', 'integer', 'min:1', function($attr, $val, $fail) use ($request) {
                    if ($val <= (int)$request->small_blind) $fail('La ciega grande debe ser mayor que la ciega pequeña.');
                }],
                'buy_in' => 'required|integer|min:1'
            ]);

            $playerId = Auth::id();

            $codigoUnico = strtoupper(Str::random(5));

            while (PokerTable::where('code', $codigoUnico)->exists()) {
                $codigoUnico = strtoupper(Str::random(5));
            }

            $mesa = PokerTable::create([
                'code' => $codigoUnico,
                'creator_id' => $playerId,
                'max_players' => $request->max_players,
                'small_blind' => $request->small_blind,
                'big_blind' => $request->big_blind,
                'status' => 'waiting',
            ]);

            Seat::create([
                'poker_table_id' => $mesa->id,
                'player_id' => $playerId,
                'position' => 1,
                'session_stack' => $request->buy_in,
            ]);

            $jugador = Auth::user();
            $jugador->chips -= $request->buy_in;
            $jugador->save();

            return response()->json([
                'success' => true,
                'message' => 'Mesa creada con exito',
                'code' => $mesa->code,
                'table_id' => $mesa->id,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'error' => 'Validación fallida',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error del servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    public function unirsePartida(Request $request)
    {
        // 1. Nos aseguramos de leer el JSON y validar el código
        if (empty($request->all())) {
            $datos = json_decode($request->getContent(), true) ?? [];
            $request->merge($datos);
        }

        $request->validate([
            'code' => 'required|string',
            'buy_in' => 'required|integer|min:1'
        ]);

        $usuarioId = Auth::id();
        $codigo = $request->code;

        // 2. Buscar la mesa por el código
        $mesa = PokerTable::where('code', $codigo)->first();

        if (!$mesa) {
            return response()->json([
                'success' => false,
                'error' => 'No se ha encontrado ninguna mesa con ese código.'
            ], 404);
        }

        // 3. Comprobar si el jugador YA está en la mesa (activo o ausente)
        $asientoExistente = Seat::where('poker_table_id', $mesa->id)
            ->where('player_id', $usuarioId)
            ->first();

        if ($asientoExistente) {
            if ($asientoExistente->is_away) {
                // Reactivar el asiento con el buy_in
                $asientoExistente->is_away = false;
                $asientoExistente->session_stack = $request->buy_in;
                $asientoExistente->is_folded = true;
                $asientoExistente->save();

                $jugador = Auth::user();
                $jugador->chips -= $request->buy_in;
                $jugador->save();

                return response()->json([
                    'success' => true,
                    'code' => $codigo,
                    'message' => 'Has vuelto a tu asiento.'
                ], 200);
            }

            return response()->json([
                'success' => true,
                'code' => $codigo,
                'message' => 'Ya estás en esta mesa. Redirigiendo...'
            ], 200);
        }

        // 4. Comprobar si la mesa está llena
        $asientosOcupados = Seat::where('poker_table_id', $mesa->id)->count();

        if ($asientosOcupados >= $mesa->max_players) {
            return response()->json([
                'success' => false,
                'error' => 'La mesa ya está llena.'
            ], 403);
        }

        Seat::create([
            'poker_table_id' => $mesa->id,
            'player_id' => $usuarioId,
            'position' => $asientosOcupados + 1,
            'session_stack' => $request->buy_in
        ]);

        $jugador = Auth::user();
        $jugador->chips -= $request->buy_in;
        $jugador->save();

        return response()->json([
            'success' => true,
            'code' => $codigo,
            'position' => $asientosOcupados + 1
        ], 200);
    }

    public function entrarPartida($codigo)
    {
        if ($codigo === 'undefined') {
            return redirect('/jugar')->with('error', 'Error al leer el código de la mesa.');
        }

        $mesa = \App\Models\PokerTable::where('code', $codigo)->first();

        if (!$mesa) {
            return redirect('/jugar')->with('error', 'Esa mesa no existe.');
        }

        // BUSCAMOS TODOS LOS ASIENTOS DE ESTA MESA Y SUS JUGADORES
        $asientos = \App\Models\Seat::where('poker_table_id', $mesa->id)
            ->join('players', 'seats.player_id', '=', 'players.id')
            ->select('seats.*', 'players.username') // Traemos los datos de la silla y el nombre del jugador
            ->orderBy('position') // Los ordenamos por su número de silla
            ->get();

        return view('partida', [
            'codigo' => $codigo,
            'mesa' => $mesa,
            'asientos' => $asientos, // Pasamos la lista a la vista
            'miId' => \Illuminate\Support\Facades\Auth::id() // Para saber cuál de todos eres tú
        ]);
    }
}