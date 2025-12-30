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
            $table->string('name')->change();
            $table->integer('price')->change();
            $table->integer('stock')->change();
            $table->string('image')->nullable()->change();
            $table->text('description')->nullable();
        });
    }

    public function down()
    {
        Schema::table('coffees', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
