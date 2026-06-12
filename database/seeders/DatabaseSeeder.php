<?php

namespace Database\Seeders;

use App\Models\Audience;
use App\Models\Avocat;
use App\Models\Decision;
use App\Models\Dossier;
use App\Models\Jurisprudence;
use App\Models\Partie;
use App\Models\Procedure;
use App\Models\Tribunal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ── Utilisateurs ── */
        User::create([
            'nom'      => 'Admin Système',
            'email'    => 'admin@cassation.ma',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        User::create([
            'nom'      => 'Maître Karim Bennani',
            'email'    => 'avocat@cassation.ma',
            'password' => Hash::make('password'),
            'role'     => 'avocat',
        ]);

        /* ── Tribunaux ── */
        $cassation = Tribunal::create([
            'nom'  => 'محكمة النقض',
            'type' => 'Cour de Cassation',
            'ville'=> 'Rabat',
        ]);

        $appel = Tribunal::create([
            'nom'  => 'محكمة الاستئناف بالرباط',
            'type' => 'Cour Appel',
            'ville'=> 'Rabat',
        ]);

        /* ── Avocats ── */
        $avocat1 = Avocat::create([
            'nom'       => 'الأستاذ محمد العلوي',
            'matricule' => 'AV-1024',
            'telephone' => '0661000000',
            'email'     => 'alaoui@avocats.ma',
        ]);

        $avocat2 = Avocat::create([
            'nom'       => 'الأستاذة سارة الإدريسي',
            'matricule' => 'AV-2048',
            'telephone' => '0662000000',
            'email'     => 'idrissi@avocats.ma',
        ]);

        /* ── Jurisprudences ── */
        Jurisprudence::create(['titre' => 'قرارات محكمة النقض',          'type' => 'naqd',     'nombre_decisions' => 51501]);
        Jurisprudence::create(['titre' => 'قرارات محاكم الاستئناف',       'type' => 'istiinaf', 'nombre_decisions' => 4524]);
        Jurisprudence::create(['titre' => 'أحكام المحاكم الابتدائية',     'type' => 'ibtidaia', 'nombre_decisions' => 966]);
        Jurisprudence::create(['titre' => 'قرارات وأحكام مصحوبة بتعاليق', 'type' => 'taaliiq',  'nombre_decisions' => 36]);

        /* ── Dossier d'exemple ── */
        $dossier = Dossier::create([
            'numero_dossier'       => '1234',
            'gharfa'               => 'MDN',
            'code_heyat'           => 3,
            'annee_enregistrement' => 2024,
            'dossier_appel'        => '5678/2022',
            'ville'                => 'Rabat',
            'type_dossier'         => 'civil',
            'mois_taon'            => 5,
            'annee_taon'           => 2023,
            'statut'               => 'قيد الدراسة',
            'mantouq'              => 'تأييد الحكم المستأنف',
            'numero_decision'      => 'D-2024-0099',
            'date_reception_greffe'=> '2024-01-15',
            'date_session'         => '2024-03-10',
            'tribunal_id'          => $cassation->id,
        ]);

        /* ── Parties ── */
        Partie::create(['nom' => 'شركة أطلس للتجارة',  'role' => 'طالب',  'dossier_id' => $dossier->id, 'avocat_id' => $avocat1->id]);
        Partie::create(['nom' => 'محمد بن الطيب',       'role' => 'مطلوب', 'dossier_id' => $dossier->id, 'avocat_id' => $avocat2->id]);

        /* ── Procédures ── */
        Procedure::create(['type' => 'إيداع المذكرة الجوابية', 'date' => '2024-02-01', 'description' => 'تم إيداع المذكرة من طرف المطلوب', 'dossier_id' => $dossier->id]);
        Procedure::create(['type' => 'تعيين المستشار المقرر',  'date' => '2024-02-15', 'description' => 'تعيين المستشار المقرر للملف',     'dossier_id' => $dossier->id]);

        /* ── Audiences ── */
        Audience::create(['date' => '2024-03-10', 'salle' => 'القاعة 1', 'dossier_id' => $dossier->id]);
        Audience::create(['date' => '2024-04-22', 'salle' => 'القاعة 3', 'dossier_id' => $dossier->id]);

        /* ── Décision ── */
        Decision::create([
            'numero_decision'  => 'D-2024-0099',
            'date_decision'    => '2024-04-22',
            'mantouq'          => 'تأييد الحكم المستأنف',
            'date_session'     => '2024-04-22',
            'dossier_id'       => $dossier->id,
            'jurisprudence_id' => Jurisprudence::where('type', 'naqd')->first()->id,
        ]);
    }
}
