<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\LobbyController;
use App\Http\Controllers\GameController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTAS PÚBLICAS (ACCESIBLES SIN LOGIN) ---
Route::get('/', function () {
    return view('inicio');
});

Route::get('/inicio', function () {
    return view('inicio');
})->name('inicio');

Route::get('/reglas', function () {
    return view('reglas');
})->name('reglas');

// Autenticación: Registro e Inicio de Sesión
Route::get('/registro', [RegistroController::class, 'index'])->name('registro.index');
Route::post('/', [RegistroController::class, 'store'])->name('registro.store');

Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Verificación de Correo (Mailtrap)
Route::get('/verificar/{id}', function ($id) {
    $player = \App\Models\Player::findOrFail($id);
    if (!$player->email_verified_at) {
        $player->email_verified_at = now();
        $player->chips = 5000;
        $player->save();
        if (session('player')) {
            session(['player' => $player->fresh()]);
        }
    }
    // Redirige al inicio limpio con mensaje de éxito
    return redirect()->route('inicio')->with('verificado', '¡Tu cuenta ha sido verificada correctamente! Se te han asignado 5000 fichas.');
})->name('verificar');


// --- RUTAS PROTEGIDAS (OBLIGATORIO ESTAR LOGUEADO) ---
Route::middleware(['auth'])->group(function () {

    // Vistas de navegación interna
    Route::get('/jugar', function () {
        return view('jugar');
    })->name('jugar');

    Route::get('/homeLoged', function () {
        return view('homeLoged');
    })->name('homeLoged');

    Route::get('/inicioLogin', function () {
        return view('inicioLogin');
    })->name('inicioLogin');

    // Perfil de usuario
    Route::get('/perfil', [PerfilController::class, 'show'])->name('perfil');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');

    // Creación y unión a mesas desde el Lobby
    Route::post('/lobby/crear-partida', [LobbyController::class, 'crearPartida']);
    Route::post('/lobby/unirse-partida', [LobbyController::class, 'unirsePartida']);

    // El Motor del Juego (Protegido para que nadie juegue por ti)
    Route::get('/partida/{code}', [GameController::class, 'show'])->name('partida.show');
    Route::get('/partida/{code}/estado', [GameController::class, 'estadoPartida']); // CORREGIDO: Eliminada la duplicada vieja
    Route::get('/partida/{code}/verificar-estado', [GameController::class, 'verificarEstado']);
    
    Route::post('/partida/{code}/empezar', [GameController::class, 'empezarPartida']);
    Route::post('/partida/{code}/avanzar', [GameController::class, 'avanzarRonda']);
    Route::post('/partida/{code}/pasar', [GameController::class, 'pasarTurno']);
    Route::post('/partida/{code}/apostar', [GameController::class, 'apostarFichas']);
    Route::post('/partida/{code}/retirarse', [GameController::class, 'retirarse']);
    Route::post('/partida/{code}/siguiente-mano', [GameController::class, 'siguienteMano']);
    Route::post('/partida/{code}/recargar', [GameController::class, 'recargarFichas']);
    Route::post('/partida/{code}/salir', [GameController::class, 'salirPartida']);
});

// Ruta de limpieza maestra para Railway
Route::get('/limpiar-todo', function() {
    \Artisan::call('view:clear');
    \Artisan::call('route:clear');
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');
    return "¡Servidor de Railway completamente limpio!";
});

Route::get('/limpiar-cache-email', function() {
    \Illuminate\Support\Facades\Artisan::call('config:clear');
    \Illuminate\Support\Facades\Artisan::call('cache:clear');
    return "¡Caché de configuración y del sistema totalmente limpia!";
});