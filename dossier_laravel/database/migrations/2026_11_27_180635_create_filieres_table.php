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
        Schema::create('filieres', function (Blueprint $table) {
            $table->integer('FILIERE_ID')->primary();
            $table->integer('DEPARTEMENT_ID')->index('fk_filieres_departement');
            $table->enum('NOM',['Genie Informatique des Systèmes Logistiques Intelligents','Genie Informatique des Systèmes Audiovisuels et Logistiques','Assemblage et Mécatronique Automobile','Technico-Commercial des Transports et Logistique','Management Logistique et Supply-Chain','Gestion Des transports','Génie Commercial et Intelligence Marketing','Marché Financier et Trading','Gestion Logistique, Transport et Commerce','Technologie de Transport et de Logistique']);
            $table->enum('CODE',['GSI','GSA','AMA','TCTL','MLS','GDT','GCIM','MFT','GLTCO','TTL']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filieres');
    }
};
