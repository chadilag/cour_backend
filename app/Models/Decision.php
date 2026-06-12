<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Decision extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_decision',
        'date_decision',
        'mantouq',
        'date_session',
        'date_desistement',
        'dossier_id',
        'jurisprudence_id',
    ];

    protected function casts(): array
    {
        return [
            'date_decision'    => 'date',
            'date_session'     => 'date',
            'date_desistement' => 'date',
        ];
    }

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(Dossier::class);
    }

    public function jurisprudence(): BelongsTo
    {
        return $this->belongsTo(Jurisprudence::class);
    }
}
