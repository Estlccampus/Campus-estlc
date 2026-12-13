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
        Schema::create('paiements', function (Blueprint $table) {
            $table->integer('PAIEMENT_ID')->primary();
            $table->char('ETUDIANT_ID')->index('fk_paiements_etudiant');
            $table->integer('MONTANT');
            $table->enum('REFERENCE',['Frais Medicaux','Premiere Tranche','Deuxieme Tranche','1ere et 2eme']);
            $table->enum('OPERATEUR', ['MTN MOBILE MONEY', 'ORANGE MONEY']);
            $table->enum('STATUT',['En attente','Payé']);
            $table->date('DATE_PAIEMENT');
            $table->text('RECU_PDF');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paiements');
    }
};
