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
        Schema::create('requetes', function (Blueprint $table) {
            $table->integer('REQUETE_ID')->primary();
            $table->integer('EC_ID')->nullable()->index('fk_requetes_e_c_s');
            $table->enum('TYPE',['ABSENCE','NOTE','AUTRE']);
            $table->text('DESCRIPTION');
            $table->char('STATUT');
            $table->text('REPONSE')->nullable();
            $table->date('DATE_SOUMISSION');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requetes');
    }
};
