<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dossiers', function (Blueprint $table) {
            $table->id();

            // رقم الملف
            $table->string('numero_dossier');

            // الغرفة - رمزها
            $table->enum('gharfa', [
                'MDN', // المدنية
                'APM', // الأحوال الشخصية و الميراث
                'AQR', // العقارية
                'TJR', // التجارية
                'IDR', // الإدارية
                'IJT', // الاجتماعية
                'JNN', // الجنائية
            ]);

            // رمز الهيئة (1 -> 13)
            $table->unsignedTinyInteger('code_heyat')->nullable();

            // سنة التسجيل
            $table->unsignedSmallInteger('annee_enregistrement');

            // الملف الاستئنافي
            $table->string('dossier_appel')->nullable();

            // المدينة
            $table->enum('ville', ['Rabat', 'Sale', 'Casablanca'])->nullable();

            // نوع الملف: مدني / جنائي
            $table->enum('type_dossier', ['civil', 'penal'])->nullable();

            // شهر/سنة تقديم الطعن
            $table->unsignedTinyInteger('mois_taon')->nullable();
            $table->unsignedSmallInteger('annee_taon')->nullable();

            // الحالة
            $table->string('statut')->nullable();

            // المنطوق
            $table->text('mantouq')->nullable();

            // رقم القرار
            $table->string('numero_decision')->nullable();

            $table->date('date_reception_greffe')->nullable();
            $table->date('date_session')->nullable();
            $table->date('date_desistement')->nullable();

            $table->foreignId('tribunal_id')
                  ->nullable()
                  ->constrained('tribunaux')
                  ->nullOnDelete();

            $table->timestamps();

            // فهرس للبحث السريع
            $table->index(
                ['numero_dossier', 'gharfa', 'code_heyat', 'annee_enregistrement'],
                'dossiers_recherche_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dossiers');
    }
};