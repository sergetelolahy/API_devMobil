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
        Schema::create('pret_bancaire', function (Blueprint $table) {
            $table->id();
            $table->string('n_compte')->unique(); // Numéro de compte, unique
            $table->string('nom_client');
            $table->string('nom_banque');
            $table->decimal('montant', 15, 2); // Montant du prêt
            $table->date('date_pret');
            $table->decimal('taux_pret', 5, 2); // Taux en pourcentage (ex: 5.25)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pret_bancaire');
    }
};
