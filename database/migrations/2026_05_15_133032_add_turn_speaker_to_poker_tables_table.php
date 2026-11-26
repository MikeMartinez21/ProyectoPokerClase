<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTurnSpeakerToPokerTablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('poker_tables', function (Blueprint $table) {
            $table->unsignedBigInteger('turn_speaker')->nullable();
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
            $table->dropColumn('turn_speaker');
        });
    }
}
