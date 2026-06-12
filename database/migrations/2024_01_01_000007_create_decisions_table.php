<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decisions', function (Blueprint $table) {
            $table->id();
            $table->string('numero_decision');
            $table->date('date_decision')->nullable();
            $table->text('mantouq')->nullable();
            $table->date('date_session')->nullable();
            $table->date('date_desistement')->nullable();

            $table->foreignId('dossier_id')
                  ->nullable()
                  ->constrained('dossiers')
                  ->nullOnDelete();

            $table->foreignId('jurisprudence_id')
                  ->nullable()
                  ->constrained('jurisprudences')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('decisions');
    }
};
