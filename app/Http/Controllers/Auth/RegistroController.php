<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;

class RegistroController extends Controller
{
    public function index()
    {
        return view('registro');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:255',
            'apellido'  => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:players,email',
            'telefono'  => 'required|string|max:20',
            'Sexo'      => 'required|in:Masculino,Femenino',
            'Usuario'   => 'required|string|max:255|unique:players,username',
            'Contraseña'=> 'required|string|min:8',
        ]);

        $player = Player::create([
            'name'      => $request->nombre,
            'surname'   => $request->apellido,
            'email'     => $request->email,
            'telephone' => $request->telefono,
            'sex'       => $request->Sexo,
            'username'  => $request->Usuario,
            'password'  => Hash::make($request->Contraseña),
        ]);

        try {
            $this->enviarMailVerificacion($player);
        } catch (\Exception $e) {
            // El registro se completa aunque falle el correo
        }

        session(['player' => $player]);
        Auth::login($player);

        return redirect()->route('inicioLogin');
    }

    private function enviarMailVerificacion(Player $player)
    {
        $url = url('/verificar/' . $player->id);

        $html = "<h1>¡Bienvenido a StarPlatinumPoker, {$player->name}!</h1>"
              . "<p>Gracias por registrarte. Verifica tu cuenta haciendo clic en el botón:</p>"
              . "<a href=\"{$url}\" style=\"display:inline-block;padding:12px 24px;background:#e74c3c;color:white;text-decoration:none;border-radius:6px;font-weight:bold;\">Verificar cuenta</a>"
              . "<p>Si no creaste esta cuenta, ignora este correo.</p>";

        Http::withHeaders([
            'Authorization' => 'Bearer ' . env('MAILTRAP_API_TOKEN'),
            'Content-Type' => 'application/json',
        ])->post('https://sandbox.api.mailtrap.io/api/send/' . env('MAILTRAP_INBOX_ID'), [
            'from' => ['email' => env('MAIL_FROM_ADDRESS', 'noreply@starplatinumpoker.com'), 'name' => 'StarPlatinumPoker'],
            'to' => [['email' => $player->email]],
            'subject' => 'Verifica tu cuenta en StarPlatinumPoker',
            'html' => $html,
        ]);
    }
}
