<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('seats', function (Blueprint $table) {
            $table->boolean('is_away')->default(false)->after('has_acted');
        });
    }

    public function down()
    {
        Schema::table('seats', function (Blueprint $table) {
            $table->dropColumn('is_away');
        });
    }
};
