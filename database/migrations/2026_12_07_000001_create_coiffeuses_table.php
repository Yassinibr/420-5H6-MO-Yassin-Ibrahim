<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coiffeuses', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 45);
            $table->string('prenom', 45);
            $table->string('specialite', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coiffeuses');
    }
};
