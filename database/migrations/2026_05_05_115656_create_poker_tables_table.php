<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePokerTablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('poker_tables', function (Blueprint $table) {
            $table->id();
            $table->string('code',10)->unique();
            $table->foreignId('creator_id')->constrained('players');
            $table->integer('max_players')->default(6);
            $table->integer('small_blind');
            $table->integer('big_blind');
            $table->enum('status',['waiting','playing','finished'])->default('waiting');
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
        Schema::dropIfExists('poker_tables');
    }
}
