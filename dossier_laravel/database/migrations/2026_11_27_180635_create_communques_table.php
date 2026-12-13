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
        Schema::create('communiques', function (Blueprint $table) {
            $table->integer('COMMUNIQUE_ID')->primary();
            $table->char('PERSO_ID')->index('fk_communiques_personnels');
            $table->char('TITRE');
            $table->text('CONTENU');
            $table->char('CIBLE');
            $table->date('DATE_PUBLICATION');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communiques');
    }
};
