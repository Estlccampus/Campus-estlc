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
        Schema::create('departement', function (Blueprint $table) {
            $table->integer('DEPARTEMENT_ID')->primary();
            $table->enum('NOM',['Genie Informatique','Genie Mecatronique','Genie Logistique','Genie des transports','Recherche opérationnelle','E-Commerce','Département des Enseignements Généraux','Département des Enseigneiments Scientifiques de Base']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departement');
    }
};
