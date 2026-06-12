<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tribunaux', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->enum('type', [
                'Cour de Cassation',
                'Cour Appel',
                'Tribunal de Premiere Instance',
                'Tribunal Administratif',
                'Tribunal de Commerce',
                'Tribunal Militaire',
            ]);
            $table->string('ville');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tribunaux');
    }
};
