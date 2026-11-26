<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PerfilController extends Controller
{
    public function show()
    {
        if (!session('player')) return redirect()->route('login');
        $player = Player::findOrFail(session('player')['id']);
        session(['player' => $player]);
        return view('perfil', compact('player'));
    }

    public function update(Request $request)
    {
        $player = Player::findOrFail(session('player')['id']);

        $request->validate([
            'name'          => 'required|string|max:255',
            'username'      => 'required|string|max:255|unique:players,username,' . $player->id,
            'password'      => 'nullable|string|min:8|confirmed',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        $player->name     = $request->name;
        $player->username = $request->username;

        if ($request->filled('password')) {
            $player->password = Hash::make($request->password);
        }

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('profile_photos', 'public');
            $player->profile_photo = $path;
        }

        $player->save();
        session(['player' => $player]);

        return redirect()->route('perfil')->with('success', 'Perfil actualizado correctamente.');
    }
}
