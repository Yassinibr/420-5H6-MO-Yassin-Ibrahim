<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Table de liaison entre commandes et produits (plusieurs à plusieurs).
        Schema::create('lignes_commande', function (Blueprint $table) {
            // Supprimer une commande supprime ses lignes.
            $table->foreignId('commande_id')->constrained('commandes')->cascadeOnDelete();
            // Un produit déjà commandé ne peut pas être supprimé.
            $table->foreignId('produit_id')->constrained('produits')->restrictOnDelete();
            $table->unsignedInteger('quantite');
            $table->decimal('prix', 8, 2); // prix unitaire au moment de la commande
            $table->timestamps();

            $table->primary(['commande_id', 'produit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lignes_commande');
    }
};
