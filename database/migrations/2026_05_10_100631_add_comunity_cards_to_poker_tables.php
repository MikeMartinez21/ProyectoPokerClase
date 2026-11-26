<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddComunityCardsToPokerTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('poker_tables', function (Blueprint $table) {
            $table->string('flop_1', 50)->nullable();
            $table->string('flop_2', 50)->nullable();
            $table->string('flop_3', 50)->nullable();
            $table->string('turn', 50)->nullable();
            $table->string('river', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('poker_tables', function (Blueprint $table) {
            $table->dropColumn(['flop_1','flop_2','flop_3','turn','river']);
        });
    }
}
