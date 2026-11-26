<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGamesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();

            //Jugador que crea la partida
            $table->foreignId('creador_id')->constrained('players')->onDelete('cascade');

            //Numero total de jugadores
            $table->integer('total_jugadores');

            //Estado de la partida
            $table->string('status')->default('Pendiente');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('games');
    }
}
