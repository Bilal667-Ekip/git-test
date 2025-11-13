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
        Schema::create('event_visitor', function (Blueprint $table) {
            $table->id();
            // Clé étrangère vers l'événement visité
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            // Clé étrangère vers l'utilisateur visiteur (nullable pour les visiteurs non connectés)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            // Adresse IP du visiteur (pour éviter les doublons ou compter les anonymes)
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_visitor');
    }
};
