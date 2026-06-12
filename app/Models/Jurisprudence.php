<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jurisprudence extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'type', 'nombre_decisions'];

    public function decisions(): HasMany
    {
        return $this->hasMany(Decision::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }
}
