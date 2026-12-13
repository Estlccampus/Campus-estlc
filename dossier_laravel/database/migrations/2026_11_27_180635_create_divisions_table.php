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
        Schema::create('divisions', function (Blueprint $table) {
            $table->integer('DIVISION_ID')->primary();
            $table->enum('NOM',['Direction','Division des Affaires Admnistratives et Financières','Division des Affaires Académiques, de la Recherche et de la Coopération','Division de la Scolarité et du Suivi des Enseignants','Division de la Formation Continue et à Distance']);
            $table->enum('CODE',['DIR','DAAF','DAARC','DSSE','DFCD']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('divisions');
    }
};
