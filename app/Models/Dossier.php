<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Dossier extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_dossier',
        'gharfa',
        'code_heyat',
        'annee_enregistrement',
        'dossier_appel',
        'ville',
        'type_dossier',
        'mois_taon',
        'annee_taon',
        'statut',
        'mantouq',
        'numero_decision',
        'date_reception_greffe',
        'date_session',
        'date_desistement',
        'tribunal_id',
    ];

    protected function casts(): array
    {
        return [
            'date_reception_greffe' => 'date',
            'date_session'          => 'date',
            'date_desistement'      => 'date',
        ];
    }

    /* ── Relations ── */
    public function tribunal(): BelongsTo
    {
        return $this->belongsTo(Tribunal::class);
    }

    public function parties(): HasMany
    {
        return $this->hasMany(Partie::class);
    }

    public function decision(): HasOne
    {
        return $this->hasOne(Decision::class);
    }

    public function audiences(): HasMany
    {
        return $this->hasMany(Audience::class);
    }

    public function procedures(): HasMany
    {
        return $this->hasMany(Procedure::class);
    }

    /* ── Helpers ── */
    public function demandeur(): HasMany
    {
        return $this->parties()->where('role', 'طالب');
    }

    public function defendeur(): HasMany
    {
        return $this->parties()->where('role', 'مطلوب');
    }
}
