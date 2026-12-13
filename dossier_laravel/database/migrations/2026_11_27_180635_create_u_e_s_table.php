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
        Schema::create('u_e_s', function (Blueprint $table) {
            $table->integer('UE_ID')->primary();
            $table->integer('SEMESTRE_ID')->index('fk_u_e_s_semestres');
            $table->integer('NIVEAU_ID')->index('fk_u_e_s_niveaux');
            $table->char('CODE');
            $table->char('NOM');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('u_e_s');
    }
};
