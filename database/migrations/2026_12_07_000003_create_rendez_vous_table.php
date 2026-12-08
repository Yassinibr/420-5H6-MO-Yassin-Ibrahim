<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendez_vous', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->time('heure');
            $table->string('statut', 45)->default('Confirmé');

            // Supprimer un client supprime aussi ses rendez-vous.
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // On ne peut pas supprimer une coiffeuse ou un service encore utilisé.
            $table->foreignId('coiffeuse_id')->constrained('coiffeuses')->restrictOnDelete();
            $table->foreignId('service_id')->constrained('services')->restrictOnDelete();

            $table->timestamps();

            // US-01 : un créneau d'une coiffeuse ne peut pas être réservé deux fois.
            $table->unique(['coiffeuse_id', 'date', 'heure']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};
