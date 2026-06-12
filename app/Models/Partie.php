<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Partie extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'role', 'dossier_id', 'avocat_id'];

    public function dossier(): BelongsTo
    {
        return $this->belongsTo(Dossier::class);
    }

    public function avocat(): BelongsTo
    {
        return $this->belongsTo(Avocat::class);
    }
}
