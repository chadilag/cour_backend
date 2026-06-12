<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recherche extends Model
{
    use HasFactory;

    protected $fillable = [
        'type_recherche',
        'numero_dossier',
        'gharfa',
        'code_heyat',
        'annee',
        'date_recherche',
        'utilisateur_id',
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}
