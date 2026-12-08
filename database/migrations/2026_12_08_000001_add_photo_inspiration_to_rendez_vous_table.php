<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            // Chemin de la photo d'inspiration dans storage/app/private (le fichier n'est pas dans la base).
            $table->string('photo_inspiration')->nullable()->after('statut');
        });
    }

    public function down(): void
    {
        Schema::table('rendez_vous', function (Blueprint $table) {
            $table->dropColumn('photo_inspiration');
        });
    }
};
