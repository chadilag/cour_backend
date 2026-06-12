<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Avocat extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'matricule', 'telephone', 'email'];

    public function parties(): HasMany
    {
        return $this->hasMany(Partie::class);
    }
}
