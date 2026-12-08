<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // US-02 : type de cheveux auquel le produit est destiné (secs, gras, normaux, boucles, colores).
            // NULL : convient à tous les types.
            $table->string('type_cheveux', 20)->nullable()->after('description')->index();
        });
    }

    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->dropIndex(['type_cheveux']);
            $table->dropColumn('type_cheveux');
        });
    }
};
