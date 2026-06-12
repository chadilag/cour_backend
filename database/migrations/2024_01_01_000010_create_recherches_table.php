<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recherches', function (Blueprint $table) {
            $table->id();
            $table->enum('type_recherche', ['numero_dossier', 'reference_originale']);
            $table->string('numero_dossier')->nullable();
            $table->string('gharfa')->nullable();
            $table->unsignedTinyInteger('code_heyat')->nullable();
            $table->unsignedSmallInteger('annee')->nullable();
            $table->timestamp('date_recherche')->useCurrent();

            $table->foreignId('utilisateur_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recherches');
    }
};
