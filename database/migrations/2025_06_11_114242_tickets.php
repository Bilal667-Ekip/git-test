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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // Clé étrangère vers l'utilisateur qui achète le ticket
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            // Clé étrangère vers l'événement concerné
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            // Statut du paiement (ex: payé, en attente, annulé)
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
            // Montant payé pour le ticket
            $table->decimal('amount', 8, 2);
            // Référence de transaction (pour le paiement en ligne)
            $table->string('transaction_reference')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
