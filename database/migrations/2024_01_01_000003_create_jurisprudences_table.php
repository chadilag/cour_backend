<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurisprudences', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->enum('type', [
                'naqd',       // قرارات محكمة النقض
                'istiinaf',   // قرارات محاكم الاستئناف
                'ibtidaia',   // أحكام ابتدائية
                'taaliiq',    // قرارات مصحوبة بتعاليق
            ]);
            $table->unsignedInteger('nombre_decisions')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurisprudences');
    }
};
