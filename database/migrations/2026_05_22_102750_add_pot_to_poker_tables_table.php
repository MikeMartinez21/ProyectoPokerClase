<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPotToPokerTablesTable extends Migration
{
    public function up()
    {
        Schema::table('poker_tables', function (Blueprint $table) {
            $table->integer('pot')->default(0);
        });
    }

    public function down()
    {
        Schema::table('poker_tables', function (Blueprint $table) {
            $table->dropColumn('pot');
        });
    }
}
