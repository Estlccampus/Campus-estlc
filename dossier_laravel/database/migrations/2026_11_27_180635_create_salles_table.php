<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('salles', function (Blueprint $table) {
            $table->integer('SALLE_ID')->primary();
            $table->char('NOM');
            $table->enum('CAMPUS',['NKOUMEKEKE','ZAMINKAN']);
            $table->integer('LATITUDE');
            $table->integer('LONGITUDE');
            $table->integer('CAPACITE');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salles');
    }
};
