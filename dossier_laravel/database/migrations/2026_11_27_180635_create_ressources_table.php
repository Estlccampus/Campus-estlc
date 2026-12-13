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
        Schema::create('ressources', function (Blueprint $table) {
            $table->integer('RESSOURCE_ID')->primary();
            $table->integer('EC_ID')->nullable()->index('fk_ressources_e_c_s');
            $table->char('PERSO_ID')->index('fk_ressources_personnels');
            $table->char('TITRE');
            $table->text('CHEMIN_FICHIER');
            $table->date('DATE_DEPOT');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ressources');
    }
};
