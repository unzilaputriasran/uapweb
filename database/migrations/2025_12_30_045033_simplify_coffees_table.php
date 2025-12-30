<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('coffees', function (Blueprint $table) {
            $table->dropColumn(['price', 'stock']);
        });
    }

    public function down()
    {
        Schema::table('coffees', function (Blueprint $table) {
            $table->integer('price')->nullable();
            $table->integer('stock')->nullable();
        });
    }
};
