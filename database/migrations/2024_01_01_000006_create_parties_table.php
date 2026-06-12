<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parties', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->enum('role', ['طالب', 'مطلوب']); // Demandeur / Défendeur

            $table->foreignId('dossier_id')
                  ->constrained('dossiers')
                  ->cascadeOnDelete();

            $table->foreignId('avocat_id')
                  ->nullable()
                  ->constrained('avocats')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parties');
    }
};
