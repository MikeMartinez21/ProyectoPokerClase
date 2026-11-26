<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'Usuario'    => 'required|string',
            'Contraseña' => 'required|string',
        ]);

        $player = Player::where('username', $request->Usuario)->first();

        if (!$player || !Hash::check($request->Contraseña, $player->password)) {
            return back()->withErrors(['login' => 'Usuario o contraseña incorrectos']);
        }

        session(['player' => $player]);
        Auth::login($player);

        return redirect()->route('inicioLogin');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget('player');
        return redirect()->route('inicio');
    }
}
